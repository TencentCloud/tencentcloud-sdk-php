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
 * 查询对比结果时指定的评测项及其指标名称
 *
 * @method ComparisonEvaluationSetKey getEvaluationSet() 获取评测项键；其中 Category 必须与执行记录的评测类别一致，否则报参数错误
 * @method void setEvaluationSet(ComparisonEvaluationSetKey $EvaluationSet) 设置评测项键；其中 Category 必须与执行记录的评测类别一致，否则报参数错误
 * @method array getMetricNames() 获取该评测项下要查询的指标名称；只返回请求指标与该评测项候选指标的交集
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMetricNames(array $MetricNames) 设置该评测项下要查询的指标名称；只返回请求指标与该评测项候选指标的交集
注意：此字段可能返回 null，表示取不到有效值。
 */
class ComparisonEvaluationSetSelection extends AbstractModel
{
    /**
     * @var ComparisonEvaluationSetKey 评测项键；其中 Category 必须与执行记录的评测类别一致，否则报参数错误
     */
    public $EvaluationSet;

    /**
     * @var array 该评测项下要查询的指标名称；只返回请求指标与该评测项候选指标的交集
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MetricNames;

    /**
     * @param ComparisonEvaluationSetKey $EvaluationSet 评测项键；其中 Category 必须与执行记录的评测类别一致，否则报参数错误
     * @param array $MetricNames 该评测项下要查询的指标名称；只返回请求指标与该评测项候选指标的交集
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("EvaluationSet",$param) and $param["EvaluationSet"] !== null) {
            $this->EvaluationSet = new ComparisonEvaluationSetKey();
            $this->EvaluationSet->deserialize($param["EvaluationSet"]);
        }

        if (array_key_exists("MetricNames",$param) and $param["MetricNames"] !== null) {
            $this->MetricNames = $param["MetricNames"];
        }
    }
}
