<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BmhMail extends Mailable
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
        $name = isset($this->data['name_product']) ? $this->data['name_product'] : $this->data['finalChoose'];
        $fee = number_format($this->data['totalFee'], 0, '', '.') . ' đồng';
        if ($name == 'An Nhàn Hưu Trí' || $name == 'Hưng Nghiệp Hưu Trí')
            $fee = number_format($this->data['phi_nam_dau'], 0, '', '.') . ' đồng';

        return $this->view('emails.bang-minh-hoa', [
            'name' => $this->data['name'],
            'phone' => $this->data['phone'],
            'email' => $this->data['email'],
            'province' => $this->data['provinceLabel'],
            'date_insurance' => isset($this->data['date_insurance']) ? $this->data['date_insurance']. ' năm': '0' ,
            'product_insurance' => $name ,
            'DOB' => $this->data['birthday'],
            'fee_insurance' => $fee,
            'link_pdf' => $this->data['link_pdf'] !== "" ? env('APP_URL').$this->data['link_pdf'] : "",
        ])->subject('Tài liệu minh họa giải pháp bảo hiểm '. $name);
    }
}
