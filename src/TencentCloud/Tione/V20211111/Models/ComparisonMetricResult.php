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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 单个指标的对比取值；缺失时 IsInvalid 为 true 且取值为零值
 *
 * @method string getMetricName() 获取指标名称
 * @method void setMetricName(string $MetricName) 设置指标名称
 * @method float getValue() 获取指标值；IsInvalid 为 true 时是零值，不能当作真实值 0
 * @method void setValue(float $Value) 设置指标值；IsInvalid 为 true 时是零值，不能当作真实值 0
 * @method string getUnit() 获取指标单位；性能指标按既有约定含在指标名中，此时为空
 * @method void setUnit(string $Unit) 设置指标单位；性能指标按既有约定含在指标名中，此时为空
 * @method boolean getIsInvalid() 获取值是否缺失 true: 请求的指标在结果中不存在，或性能结果文件缺失，Value 为零值 false: Value 是结果中的真实值
 * @method void setIsInvalid(boolean $IsInvalid) 设置值是否缺失 true: 请求的指标在结果中不存在，或性能结果文件缺失，Value 为零值 false: Value 是结果中的真实值
 */
class ComparisonMetricResult extends AbstractModel
{
    /**
     * @var string 指标名称
     */
    public $MetricName;

    /**
     * @var float 指标值；IsInvalid 为 true 时是零值，不能当作真实值 0
     */
    public $Value;

    /**
     * @var string 指标单位；性能指标按既有约定含在指标名中，此时为空
     */
    public $Unit;

    /**
     * @var boolean 值是否缺失 true: 请求的指标在结果中不存在，或性能结果文件缺失，Value 为零值 false: Value 是结果中的真实值
     */
    public $IsInvalid;

    /**
     * @param string $MetricName 指标名称
     * @param float $Value 指标值；IsInvalid 为 true 时是零值，不能当作真实值 0
     * @param string $Unit 指标单位；性能指标按既有约定含在指标名中，此时为空
     * @param boolean $IsInvalid 值是否缺失 true: 请求的指标在结果中不存在，或性能结果文件缺失，Value 为零值 false: Value 是结果中的真实值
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
        if (array_key_exists("MetricName",$param) and $param["MetricName"] !== null) {
            $this->MetricName = $param["MetricName"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }

        if (array_key_exists("Unit",$param) and $param["Unit"] !== null) {
            $this->Unit = $param["Unit"];
        }

        if (array_key_exists("IsInvalid",$param) and $param["IsInvalid"] !== null) {
            $this->IsInvalid = $param["IsInvalid"];
        }
    }
}
