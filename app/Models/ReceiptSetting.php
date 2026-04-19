<?php


class ReceiptSetting extends Model
{
    protected string $table = 'receipt_settings';

    public function getSettings()
    {
        $sql = "SELECT * FROM receipt_settings WHERE id = 1 LIMIT 1";
        $result = $this->query($sql);
        if (empty($result)) {
            return [
                'id' => 1,
                'store_name' => 'TOKO SAYA',
                'store_address' => 'Jl. Contoh No. 123',
                'store_phone' => '021-1234567',
                'store_email' => '',
                'store_website' => '',
                'header_text' => '',
                'footer_text' => 'Terima kasih atas kunjungan Anda!',
                'show_logo' => 0,
                'show_tax' => 1,
                'show_discount' => 1,
                'show_customer' => 1,
                'paper_width' => '80mm',
                'font_size' => 'normal',
                'template' => 'standard'
            ];
        }
        return $result[0];
    }

    public function saveSettings($data, $userId)
    {
        $data['updated_by'] = $userId;
        $data['updated_at'] = date('Y-m-d H:i:s');
        $existing = $this->query("SELECT id FROM receipt_settings WHERE id = 1");
        if (empty($existing)) {
            $data['id'] = 1;
            return $this->create($data);
        }
        return $this->update(1, $data);
    }
}