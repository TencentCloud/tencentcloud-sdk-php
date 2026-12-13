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
namespace TencentCloud\Cloudhsm\V20191112\Models;
use TencentCloud\Common\AbstractModel;

/**
 * InquiryPriceBuyVsm请求参数结构体
 *
 * @method integer getGoodsNum() 获取<p>需购买实例的数量</p>
 * @method void setGoodsNum(integer $GoodsNum) 设置<p>需购买实例的数量</p>
 * @method integer getPayMode() 获取<p>付费模式：0表示按需计费/后付费，1表示预付费</p>
 * @method void setPayMode(integer $PayMode) 设置<p>付费模式：0表示按需计费/后付费，1表示预付费</p>
 * @method string getTimeSpan() 获取<p>商品的时间大小，整型参数，举例：当TimeSpan为1，TimeUnit为m时，表示询价购买时长为1个月时的价格</p>
 * @method void setTimeSpan(string $TimeSpan) 设置<p>商品的时间大小，整型参数，举例：当TimeSpan为1，TimeUnit为m时，表示询价购买时长为1个月时的价格</p>
 * @method string getTimeUnit() 获取<p>商品的时间单位，m表示月，y表示年</p>
 * @method void setTimeUnit(string $TimeUnit) 设置<p>商品的时间单位，m表示月，y表示年</p>
 * @method string getType() 获取<p>默认为CREATE，可选RENEW</p>
 * @method void setType(string $Type) 设置<p>默认为CREATE，可选RENEW</p>
 * @method string getHsmType() 获取<p>Hsm服务类型，可选值virtualization、physical、GHSM、EHSM、SHSM</p>
 * @method void setHsmType(string $HsmType) 设置<p>Hsm服务类型，可选值virtualization、physical、GHSM、EHSM、SHSM</p>
 * @method string getCurrency() 获取<p>货币类型，默认为CNY</p>
 * @method void setCurrency(string $Currency) 设置<p>货币类型，默认为CNY</p>
 */
class InquiryPriceBuyVsmRequest extends AbstractModel
{
    /**
     * @var integer <p>需购买实例的数量</p>
     */
    public $GoodsNum;

    /**
     * @var integer <p>付费模式：0表示按需计费/后付费，1表示预付费</p>
     */
    public $PayMode;

    /**
     * @var string <p>商品的时间大小，整型参数，举例：当TimeSpan为1，TimeUnit为m时，表示询价购买时长为1个月时的价格</p>
     */
    public $TimeSpan;

    /**
     * @var string <p>商品的时间单位，m表示月，y表示年</p>
     */
    public $TimeUnit;

    /**
     * @var string <p>默认为CREATE，可选RENEW</p>
     */
    public $Type;

    /**
     * @var string <p>Hsm服务类型，可选值virtualization、physical、GHSM、EHSM、SHSM</p>
     */
    public $HsmType;

    /**
     * @var string <p>货币类型，默认为CNY</p>
     */
    public $Currency;

    /**
     * @param integer $GoodsNum <p>需购买实例的数量</p>
     * @param integer $PayMode <p>付费模式：0表示按需计费/后付费，1表示预付费</p>
     * @param string $TimeSpan <p>商品的时间大小，整型参数，举例：当TimeSpan为1，TimeUnit为m时，表示询价购买时长为1个月时的价格</p>
     * @param string $TimeUnit <p>商品的时间单位，m表示月，y表示年</p>
     * @param string $Type <p>默认为CREATE，可选RENEW</p>
     * @param string $HsmType <p>Hsm服务类型，可选值virtualization、physical、GHSM、EHSM、SHSM</p>
     * @param string $Currency <p>货币类型，默认为CNY</p>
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
        if (array_key_exists("GoodsNum",$param) and $param["GoodsNum"] !== null) {
            $this->GoodsNum = $param["GoodsNum"];
        }

        if (array_key_exists("PayMode",$param) and $param["PayMode"] !== null) {
            $this->PayMode = $param["PayMode"];
        }

        if (array_key_exists("TimeSpan",$param) and $param["TimeSpan"] !== null) {
            $this->TimeSpan = $param["TimeSpan"];
        }

        if (array_key_exists("TimeUnit",$param) and $param["TimeUnit"] !== null) {
            $this->TimeUnit = $param["TimeUnit"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("HsmType",$param) and $param["HsmType"] !== null) {
            $this->HsmType = $param["HsmType"];
        }

        if (array_key_exists("Currency",$param) and $param["Currency"] !== null) {
            $this->Currency = $param["Currency"];
        }
    }
}
