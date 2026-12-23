<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BmhMailForLead extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    private $data;

    public function __construct($data)
    {
        //
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $title = (int)$this->data['type'] === 1 ? "Tài liệu minh họa giải pháp bảo hiểm " : "Khách hàng cần tư vấn giải pháp bảo hiểm ";

        $fee = number_format($this->data['totalFee'], 0, '', '.') . ' đồng';
        $totalMoney = number_format($this->data['totalMoney'], 0, '', '.') . ' đồng';

        if ($this->data['name_product'] == 'An Nhàn Hưu Trí' || $this->data['name_product'] == 'Hưng Nghiệp Hưu Trí'){
            $fee = number_format($this->data['phi_nam_dau'], 0, '', '.') . ' đồng';
            $totalMoney = number_format($this->data['muc_bao_ve'], 0, '', '.') . ' đồng';
        }


        return $this->view('emails.bang-minh-hoa-for-lead', [
            'name' => $this->data['name'],
            'phone' => $this->data['phone'],
            'email' => $this->data['email'],
            'province' => $this->data['provinceLabel'],
            'sex' => $this->data['gender'] == 1 ? 'Nam' : 'Nữ',
            'date_insurance' => $this->data['date_insurance'] ?? 0 . ' năm',
            'product_insurance' => $this->data['name_product'],
            'DOB' => $this->data['birthday'],
            'totalMoney' => $totalMoney,
            'district' => $this->data['districtLabel'],
            'income' => number_format($this->data['income'], 0, '', '.') . ' đồng',
            'fee_insurance' => $fee,
            'link_pdf' => $this->data['link_pdf'] !== "" ? env('APP_URL').$this->data['link_pdf'] : "",
        ])->subject($title . $this->data['name_product']);
    }
}
