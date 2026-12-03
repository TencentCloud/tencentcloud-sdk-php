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
 * 基线对比的扁平指标点，一条记录表示某基线在某评测项某指标上的取值
 *
 * @method string getBaselineId() 获取该指标点来自哪条基线
 * @method void setBaselineId(string $BaselineId) 设置该指标点来自哪条基线
 * @method ComparisonModelIdentity getModel() 获取该基线的模型身份
 * @method void setModel(ComparisonModelIdentity $Model) 设置该基线的模型身份
 * @method ComparisonEvaluationSetKey getEvaluationSet() 获取该指标点所属的评测项
 * @method void setEvaluationSet(ComparisonEvaluationSetKey $EvaluationSet) 设置该指标点所属的评测项
 * @method string getMetricName() 获取指标名称
 * @method void setMetricName(string $MetricName) 设置指标名称
 * @method float getValue() 获取指标值；IsInvalid 为 true 时是零值，不能当作真实值 0
 * @method void setValue(float $Value) 设置指标值；IsInvalid 为 true 时是零值，不能当作真实值 0
 * @method string getUnit() 获取指标单位，基线对比中恒为空，单位按既有约定包含在 MetricName 中
 * @method void setUnit(string $Unit) 设置指标单位，基线对比中恒为空，单位按既有约定包含在 MetricName 中
 * @method boolean getIsInvalid() 获取值是否缺失 true: 该基线在这个评测集下没有这个指标，Value 为零值，不能当作真实值 0 false: Value 是基线中保存的真实值
 * @method void setIsInvalid(boolean $IsInvalid) 设置值是否缺失 true: 该基线在这个评测集下没有这个指标，Value 为零值，不能当作真实值 0 false: Value 是基线中保存的真实值
 */
class ComparisonMetricPoint extends AbstractModel
{
    /**
     * @var string 该指标点来自哪条基线
     */
    public $BaselineId;

    /**
     * @var ComparisonModelIdentity 该基线的模型身份
     */
    public $Model;

    /**
     * @var ComparisonEvaluationSetKey 该指标点所属的评测项
     */
    public $EvaluationSet;

    /**
     * @var string 指标名称
     */
    public $MetricName;

    /**
     * @var float 指标值；IsInvalid 为 true 时是零值，不能当作真实值 0
     */
    public $Value;

    /**
     * @var string 指标单位，基线对比中恒为空，单位按既有约定包含在 MetricName 中
     */
    public $Unit;

    /**
     * @var boolean 值是否缺失 true: 该基线在这个评测集下没有这个指标，Value 为零值，不能当作真实值 0 false: Value 是基线中保存的真实值
     */
    public $IsInvalid;

    /**
     * @param string $BaselineId 该指标点来自哪条基线
     * @param ComparisonModelIdentity $Model 该基线的模型身份
     * @param ComparisonEvaluationSetKey $EvaluationSet 该指标点所属的评测项
     * @param string $MetricName 指标名称
     * @param float $Value 指标值；IsInvalid 为 true 时是零值，不能当作真实值 0
     * @param string $Unit 指标单位，基线对比中恒为空，单位按既有约定包含在 MetricName 中
     * @param boolean $IsInvalid 值是否缺失 true: 该基线在这个评测集下没有这个指标，Value 为零值，不能当作真实值 0 false: Value 是基线中保存的真实值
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
        if (array_key_exists("BaselineId",$param) and $param["BaselineId"] !== null) {
            $this->BaselineId = $param["BaselineId"];
        }

        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = new ComparisonModelIdentity();
            $this->Model->deserialize($param["Model"]);
        }

        if (array_key_exists("EvaluationSet",$param) and $param["EvaluationSet"] !== null) {
            $this->EvaluationSet = new ComparisonEvaluationSetKey();
            $this->EvaluationSet->deserialize($param["EvaluationSet"]);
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
