<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_model extends CI_Model
{
    public $statuses = array(
        'menunggu_konfirmasi',
        'diproses',
        'siap_diambil',
        'selesai',
        'batal'
    );

    /**
     * Membuat pesanan baru dan mengurangi stok dalam satu transaksi.
     * Return: array(TRUE, kode_pesanan) atau array(FALSE, pesan_error)
     */
    public function create($customer, $items, $initial_status = 'menunggu_konfirmasi')
    {
        if (empty($items)) {
            return array(FALSE, 'Keranjang pesanan masih kosong.');
        }

        $this->db->trans_begin();

        $lines = array();
        $total = 0;

        foreach ($items as $it) {
            $qty = isset($it['qty']) ? (int) $it['qty'] : 0;
            $product_id = isset($it['id']) ? (int) $it['id'] : 0;
            $size = isset($it['size']) ? strtoupper(trim((string) $it['size'])) : '';

            if ($qty < 1 || $product_id < 1) {
                $this->db->trans_rollback();
                return array(FALSE, 'Data produk atau jumlah pesanan tidak valid.');
            }

            if (!in_array($size, size_list(), TRUE)) {
                $this->db->trans_rollback();
                return array(FALSE, 'Ukuran produk tidak valid.');
            }

            $row = $this->db->query(
                'SELECT id, name, price, cost, stock
                 FROM products
                 WHERE id = ? AND is_active = 1
                 FOR UPDATE',
                array($product_id)
            )->row();

            if (!$row) {
                $this->db->trans_rollback();
                return array(FALSE, 'Salah satu produk sudah tidak tersedia.');
            }

            $size_row = $this->db->query(
                'SELECT stock
                 FROM product_sizes
                 WHERE product_id = ? AND size = ?
                 FOR UPDATE',
                array($product_id, $size)
            )->row();

            $size_stock = $size_row ? (int) $size_row->stock : 0;

            if ($size_stock < $qty) {
                $this->db->trans_rollback();
                return array(
                    FALSE,
                    'Stok "' . $row->name . '" ukuran ' . $size . ' tidak mencukupi (tersisa ' . $size_stock . ').'
                );
            }

            $subtotal = $row->price * $qty;
            $total += $subtotal;

            $lines[] = array(
                'product_id'   => $row->id,
                'product_name' => $row->name,
                'size'         => $size,
                'price'        => $row->price,
                'cost'         => (int) $row->cost,
                'qty'          => $qty,
                'subtotal'     => $subtotal
            );
        }

        $customer['code'] = $this->generate_code();
        $customer['items_total'] = $total;
        $customer['base_fee'] = (int) $this->config->item('site_base_fee');

        $customer['delivery_fee'] =
            (isset($customer['order_type']) && $customer['order_type'] === 'delivery')
                ? max(0, (int) (isset($customer['delivery_fee']) ? $customer['delivery_fee'] : 0))
                : 0;

        $uid = isset($customer['user_id']) ? (int) $customer['user_id'] : 0;
        $customer['user_id'] = $uid > 0 ? $uid : NULL;

        $customer['discount'] = $this->first_order_discount($uid, $total);

        $customer['total'] = max(
            0,
            $total
            + $customer['base_fee']
            + $customer['delivery_fee']
            - $customer['discount']
        );

        // Status awal pesanan baru.
        $status = in_array($initial_status, array('menunggu_konfirmasi', 'selesai'), TRUE)
            ? $initial_status
            : 'menunggu_konfirmasi';
        $customer['status'] = $status;
        $customer['created_at'] = date('Y-m-d H:i:s');
        if ($this->db->field_exists('selesai_at', 'orders')) {
            $customer['selesai_at'] = ($status === 'selesai') ? $customer['created_at'] : NULL;
        }
        if ($status === 'selesai' && $uid > 0) {
            $per = max(1, (int) $this->config->item('site_points_per'));
            $customer['points_awarded'] = (int) floor($customer['total'] / $per);
        }

        $this->db->insert('orders', $customer);
        $order_id = $this->db->insert_id();

        if (!$order_id) {
            $this->db->trans_rollback();
            return array(FALSE, 'Gagal menyimpan data pesanan.');
        }

        if (!empty($customer['points_awarded'])) {
            $this->user_model->add_points($uid, (int) $customer['points_awarded']);
        }

        foreach ($lines as &$line) {
            $line['order_id'] = $order_id;
        }
        unset($line);

        $this->db->insert_batch('order_items', $lines);

        foreach ($lines as $line) {
            $this->db->set(
                'stock',
                'stock - ' . (int) $line['qty'],
                FALSE
            )
            ->where('product_id', (int) $line['product_id'])
            ->where('size', $line['size'])
            ->update('product_sizes');

            $this->db->set(
                'stock',
                'stock - ' . (int) $line['qty'],
                FALSE
            )
            ->where('id', (int) $line['product_id'])
            ->update('products');
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return array(
                FALSE,
                'Terjadi kesalahan saat menyimpan pesanan. Silakan coba lagi.'
            );
        }

        $this->db->trans_commit();

        // Arus kas: catat pemasukan penjualan setelah pesanan commit.
        // Kegagalan kas tidak boleh menggagalkan atau menahan pesanan.
        if ($status === 'selesai') {
            try {
                $this->load->model('kas_model');
                $this->kas_model->catat_penjualan($order_id);
            } catch (Throwable $e) {
                log_message('error', 'Kas penjualan gagal (create #'.$order_id.'): '.$e->getMessage());
            }
        }

        return array(TRUE, $customer['code']);
    }

    /**
     * Membuat kode pesanan unik.
     */
    protected function generate_code()
    {
        do {
            $code = 'INV-' . date('ymd') . '-' .
                strtoupper(random_string('alnum', 6));
        } while (
            $this->db->where('code', $code)
                ->count_all_results('orders') > 0
        );

        return $code;
    }

    /**
     * Diskon pesanan pertama untuk member.
     */
    public function first_order_discount($user_id, $items_total)
    {
        $pct = (int) $this->config->item('site_first_discount');
        $max = (int) $this->config->item('site_first_discount_max');

        if ((int) $user_id < 1 || $pct < 1 || $items_total < 1) {
            return 0;
        }

        $used = $this->db
            ->where('user_id', (int) $user_id)
            ->where('status !=', 'batal')
            ->count_all_results('orders');

        if ($used > 0) {
            return 0;
        }

        $discount = (int) floor($items_total * $pct / 100);

        return $max > 0 ? min($discount, $max) : $discount;
    }

    public function get_by_user($user_id, $limit = 20, $offset = 0)
    {
        return $this->db
            ->where('user_id', (int) $user_id)
            ->order_by('id', 'DESC')
            ->limit($limit, $offset)
            ->get('orders')
            ->result();
    }

    public function count_by_user($user_id)
    {
        return $this->db
            ->where('user_id', (int) $user_id)
            ->count_all_results('orders');
    }

    public function find_by_user_code($user_id, $code)
    {
        return $this->db->get_where('orders', array(
            'user_id' => (int) $user_id,
            'code'    => $code
        ))->row();
    }

    public function find($id)
    {
        return $this->db->get_where('orders', array(
            'id' => (int) $id
        ))->row();
    }

    public function find_by_code($code)
    {
        return $this->db->get_where('orders', array(
            'code' => $code
        ))->row();
    }

    public function items($order_id)
    {
        return $this->db->get_where('order_items', array(
            'order_id' => (int) $order_id
        ))->result();
    }

    public function returns($order_id)
    {
        return $this->db->select(
                'r.return_no, r.type, r.qty, r.amount, r.size_from, r.size_to, r.created_at,
                 COALESCE(p.name, oi.product_name, CONCAT("Produk #", r.product_id)) AS product_name',
                FALSE
            )
            ->join('order_items oi', 'oi.id = r.order_item_id', 'left')
            ->join('products p', 'p.id = r.product_id', 'left')
            ->where('r.order_id', (int) $order_id)
            ->order_by('r.created_at', 'DESC')
            ->get('returns r')
            ->result();
    }

    public function return_counts($order_ids)
    {
        $ids = array_values(array_unique(array_map('intval', (array) $order_ids)));
        $ids = array_values(array_filter($ids));
        if (empty($ids)) {
            return array();
        }

        $rows = $this->db->select('order_id, COUNT(*) AS total')
            ->where_in('order_id', $ids)
            ->group_by('order_id')
            ->get('returns')
            ->result();

        $counts = array();
        foreach ($rows as $row) {
            $counts[(int) $row->order_id] = (int) $row->total;
        }

        return $counts;
    }

    public function get_all($status = NULL, $limit = 15, $offset = 0, $q = NULL)
    {
        $this->filter($status, $q);

        return $this->db
            ->order_by('id', 'DESC')
            ->limit($limit, $offset)
            ->get('orders')
            ->result();
    }

    public function count_all($status = NULL, $q = NULL)
    {
        $this->filter($status, $q);

        return $this->db->count_all_results('orders');
    }

    protected function filter($status, $q)
    {
        // Tetap mendukung status lama "pending" untuk filter pesanan terdahulu.
        if ($status === 'pending') {
            $this->db->where_in('status', array(
                'pending',
                'menunggu_konfirmasi'
            ));
        } elseif ($status && in_array($status, $this->statuses, TRUE)) {
            $this->db->where('status', $status);
        }

        if ($q) {
            $this->db->group_start()
                ->like('code', $q)
                ->or_like('customer_name', $q)
                ->or_like('phone', $q)
                ->group_end();
        }
    }

    /**
     * Memperbarui status pesanan.
     *
     * Alur normal:
     * Menunggu Konfirmasi -> Diproses -> Siap Diambil -> Selesai
     *
     * Status batal dapat diterapkan selama pesanan belum selesai atau batal.
     */
    public function update_status($id, $new)
    {
        if (!in_array($new, $this->statuses, TRUE)) {
            return array(FALSE, 'Status tidak valid.');
        }

        $this->db->trans_begin();

        $order = $this->db->query(
            'SELECT * FROM orders WHERE id = ? FOR UPDATE',
            array((int) $id)
        )->row();

        if (!$order) {
            $this->db->trans_rollback();
            return array(FALSE, 'Pesanan tidak ditemukan.');
        }

        // Menormalkan status lama agar pesanan terdahulu tetap dapat diproses.
        $current = $order->status === 'pending'
            ? 'menunggu_konfirmasi'
            : $order->status;

        if ($current === 'batal') {
            $this->db->trans_rollback();
            return array(FALSE, 'Pesanan yang sudah dibatalkan tidak dapat diubah.');
        }

        if ($current === 'selesai') {
            $this->db->trans_rollback();
            return array(FALSE, 'Pesanan yang sudah selesai tidak dapat diubah.');
        }

        if ($current === $new) {
            $this->db->trans_rollback();
            return array(TRUE, 'Status tidak berubah.');
        }

        // Urutan status normal.
        $flow = array(
            'menunggu_konfirmasi',
            'diproses',
            'siap_diambil',
            'selesai'
        );

        if ($new !== 'batal') {
            $current_index = array_search($current, $flow, TRUE);
            $new_index = array_search($new, $flow, TRUE);

            if (
                $current_index === FALSE ||
                $new_index === FALSE ||
                $new_index !== $current_index + 1
            ) {
                $this->db->trans_rollback();
                return array(
                    FALSE,
                    'Status harus diubah secara berurutan sesuai alur pesanan.'
                );
            }
        }

        // Jika dibatalkan, stok dikembalikan.
        if ($new === 'batal') {
            $items = $this->items($id);

            foreach ($items as $item) {
                if (!empty($item->product_id)) {
                    if (!empty($item->size)) {
                        $this->db->set(
                            'stock',
                            'stock + ' . (int) $item->qty,
                            FALSE
                        )
                        ->where('product_id', (int) $item->product_id)
                        ->where('size', $item->size)
                        ->update('product_sizes');
                    }

                    $this->db->set(
                        'stock',
                        'stock + ' . (int) $item->qty,
                        FALSE
                    )
                    ->where('id', (int) $item->product_id)
                    ->update('products');
                }
            }
        }

        $upd = array('status' => $new);
        if ($this->db->field_exists('selesai_at', 'orders')) {
            if ($new === 'selesai' && $current !== 'selesai') { $upd['selesai_at'] = date('Y-m-d H:i:s'); }
            elseif ($current === 'selesai' && $new !== 'selesai') { $upd['selesai_at'] = NULL; }
        }
        $this->db->where('id', (int) $id)->update('orders', $upd);

        // Reward points diberikan saat pesanan selesai.
        if (!empty($order->user_id)) {
            $points_awarded = isset($order->points_awarded)
                ? (int) $order->points_awarded
                : 0;

            if ($new === 'selesai' && $points_awarded === 0) {
                $per = max(1, (int) $this->config->item('site_points_per'));
                $points = (int) floor($order->total / $per);

                if ($points > 0) {
                    $this->user_model->add_points(
                        (int) $order->user_id,
                        $points
                    );

                    $this->db->where('id', (int) $id)->update(
                        'orders',
                        array('points_awarded' => $points)
                    );
                }
            } elseif ($new === 'batal' && $points_awarded > 0) {
                $this->user_model->add_points(
                    (int) $order->user_id,
                    -$points_awarded
                );

                $this->db->where('id', (int) $id)->update(
                    'orders',
                    array('points_awarded' => 0)
                );
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return array(FALSE, 'Gagal mengubah status.');
        }

        $this->db->trans_commit();

        // Arus kas: catat pemasukan penjualan setelah status selesai commit.
        // Kegagalan kas tidak boleh menggagalkan perubahan status pesanan.
        if ($new === 'selesai') {
            try {
                $this->load->model('kas_model');
                $this->kas_model->catat_penjualan((int) $id);
            } catch (Throwable $e) {
                log_message('error', 'Kas penjualan gagal (update #'.(int) $id.'): '.$e->getMessage());
            }
        }

        return array(TRUE, 'Status pesanan diperbarui.');
    }

    /**
     * Statistik pesanan untuk dashboard.
     */
    public function stats()
    {
        $stats = new stdClass();
        $stats->total_orders = $this->db->where('status','selesai')->count_all_results('orders');
        $stats->pending = $this->db->where_in('status', array('pending','menunggu_konfirmasi'))->count_all_results('orders');
        $date_expr = $this->db->field_exists('selesai_at', 'orders') ? 'COALESCE(selesai_at, created_at)' : 'created_at';
        $result = $this->db->select_sum('total')->where('status', 'selesai')->get('orders')->row();
        $stats->revenue = $result ? (int) $result->total : 0;
        $row = $this->db->query("SELECT COALESCE(SUM(total),0) AS total FROM orders WHERE status = 'selesai' AND $date_expr >= ?", array(date('Y-m-01 00:00:00')))->row();
        $stats->revenue_month = $row ? (int) $row->total : 0;
        $p = $this->db->query("SELECT COUNT(*) AS orders, COALESCE(SUM(total),0) AS total, MIN(created_at) AS oldest FROM orders WHERE status NOT IN ('selesai','batal')")->row();
        $stats->proses_orders = $p ? (int) $p->orders : 0;
        $stats->proses_total = $p ? (int) $p->total : 0;
        $stats->proses_oldest = $p ? $p->oldest : NULL;
        return $stats;
    }
}