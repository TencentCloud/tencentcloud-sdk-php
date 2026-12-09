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
namespace TencentCloud\Svp\V20240125\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 节省计划覆盖率聚合数据
 *
 * @method string getDatePoint() 获取<p>聚合时间维度，按天聚合格式为yyyy-MM-dd，按月聚合格式为yyyy-MM</p>
 * @method void setDatePoint(string $DatePoint) 设置<p>聚合时间维度，按天聚合格式为yyyy-MM-dd，按月聚合格式为yyyy-MM</p>
 * @method float getRate() 获取<p>覆盖率结果，取值[0, 100]</p>
 * @method void setRate(float $Rate) 设置<p>覆盖率结果，取值[0, 100]</p>
 * @method float getSpCoveredAmount() 获取<p>节省计划覆盖金额（即节省计划支付金额）</p>
 * @method void setSpCoveredAmount(float $SpCoveredAmount) 设置<p>节省计划覆盖金额（即节省计划支付金额）</p>
 * @method float getSpUncoveredAmount() 获取<p>节省计划未覆盖金额（即优惠后总价）</p>
 * @method void setSpUncoveredAmount(float $SpUncoveredAmount) 设置<p>节省计划未覆盖金额（即优惠后总价）</p>
 */
class SavingPlanCoverageRate extends AbstractModel
{
    /**
     * @var string <p>聚合时间维度，按天聚合格式为yyyy-MM-dd，按月聚合格式为yyyy-MM</p>
     */
    public $DatePoint;

    /**
     * @var float <p>覆盖率结果，取值[0, 100]</p>
     */
    public $Rate;

    /**
     * @var float <p>节省计划覆盖金额（即节省计划支付金额）</p>
     */
    public $SpCoveredAmount;

    /**
     * @var float <p>节省计划未覆盖金额（即优惠后总价）</p>
     */
    public $SpUncoveredAmount;

    /**
     * @param string $DatePoint <p>聚合时间维度，按天聚合格式为yyyy-MM-dd，按月聚合格式为yyyy-MM</p>
     * @param float $Rate <p>覆盖率结果，取值[0, 100]</p>
     * @param float $SpCoveredAmount <p>节省计划覆盖金额（即节省计划支付金额）</p>
     * @param float $SpUncoveredAmount <p>节省计划未覆盖金额（即优惠后总价）</p>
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
        if (array_key_exists("DatePoint",$param) and $param["DatePoint"] !== null) {
            $this->DatePoint = $param["DatePoint"];
        }

        if (array_key_exists("Rate",$param) and $param["Rate"] !== null) {
            $this->Rate = $param["Rate"];
        }

        if (array_key_exists("SpCoveredAmount",$param) and $param["SpCoveredAmount"] !== null) {
            $this->SpCoveredAmount = $param["SpCoveredAmount"];
        }

        if (array_key_exists("SpUncoveredAmount",$param) and $param["SpUncoveredAmount"] !== null) {
            $this->SpUncoveredAmount = $param["SpUncoveredAmount"];
        }
    }
}
