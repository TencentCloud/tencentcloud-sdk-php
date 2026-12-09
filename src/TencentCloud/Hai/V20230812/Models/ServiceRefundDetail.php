<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Hai\V20230812\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 销毁服务退款信息
 *
 * @method string getServiceId() 获取<p>服务ID</p>
 * @method void setServiceId(string $ServiceId) 设置<p>服务ID</p>
 * @method float getRefunds() 获取<p>退款金额（元）</p>
 * @method void setRefunds(float $Refunds) 设置<p>退款金额（元）</p>
 * @method string getPriceDetail() 获取<p>价格计算详情（计费公式）</p>
 * @method void setPriceDetail(string $PriceDetail) 设置<p>价格计算详情（计费公式）</p>
 */
class ServiceRefundDetail extends AbstractModel
{
    /**
     * @var string <p>服务ID</p>
     */
    public $ServiceId;

    /**
     * @var float <p>退款金额（元）</p>
     */
    public $Refunds;

    /**
     * @var string <p>价格计算详情（计费公式）</p>
     */
    public $PriceDetail;

    /**
     * @param string $ServiceId <p>服务ID</p>
     * @param float $Refunds <p>退款金额（元）</p>
     * @param string $PriceDetail <p>价格计算详情（计费公式）</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("ServiceId",$param) and $param["ServiceId"] !== null) {
            $this->ServiceId = $param["ServiceId"];
        }

        if (array_key_exists("Refunds",$param) and $param["Refunds"] !== null) {
            $this->Refunds = $param["Refunds"];
        }

        if (array_key_exists("PriceDetail",$param) and $param["PriceDetail"] !== null) {
            $this->PriceDetail = $param["PriceDetail"];
        }
    }
}
