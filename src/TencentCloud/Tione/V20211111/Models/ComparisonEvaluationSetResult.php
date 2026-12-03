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
 * 单个评测项下的对比指标结果
 *
 * @method ComparisonEvaluationSetKey getEvaluationSet() 获取该组指标所属的评测项
 * @method void setEvaluationSet(ComparisonEvaluationSetKey $EvaluationSet) 设置该组指标所属的评测项
 * @method array getMetrics() 获取该评测项下的指标取值
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMetrics(array $Metrics) 设置该评测项下的指标取值
注意：此字段可能返回 null，表示取不到有效值。
 */
class ComparisonEvaluationSetResult extends AbstractModel
{
    /**
     * @var ComparisonEvaluationSetKey 该组指标所属的评测项
     */
    public $EvaluationSet;

    /**
     * @var array 该评测项下的指标取值
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Metrics;

    /**
     * @param ComparisonEvaluationSetKey $EvaluationSet 该组指标所属的评测项
     * @param array $Metrics 该评测项下的指标取值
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

        if (array_key_exists("Metrics",$param) and $param["Metrics"] !== null) {
            $this->Metrics = [];
            foreach ($param["Metrics"] as $key => $value){
                $obj = new ComparisonMetricResult();
                $obj->deserialize($value);
                array_push($this->Metrics, $obj);
            }
        }
    }
}
