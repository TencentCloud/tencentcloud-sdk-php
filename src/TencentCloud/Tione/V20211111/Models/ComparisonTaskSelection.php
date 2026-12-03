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
 * 查询对比结果时指定的执行记录、模型下标与评测项指标范围
 *
 * @method string getTaskId() 获取执行记录ID
 * @method void setTaskId(string $TaskId) 设置执行记录ID
 * @method integer getModelIndex() 获取必须原样使用 Context 为当前 TaskId 返回的值，不能由前端计算或跨 execution 复用 从 0 开始，与其它接口响应中从 1 开始的 ModelIndex 不是同一口径
 * @method void setModelIndex(integer $ModelIndex) 设置必须原样使用 Context 为当前 TaskId 返回的值，不能由前端计算或跨 execution 复用 从 0 开始，与其它接口响应中从 1 开始的 ModelIndex 不是同一口径
 * @method array getEvaluationSetSelections() 获取该模型要查询的评测项与指标范围
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEvaluationSetSelections(array $EvaluationSetSelections) 设置该模型要查询的评测项与指标范围
注意：此字段可能返回 null，表示取不到有效值。
 */
class ComparisonTaskSelection extends AbstractModel
{
    /**
     * @var string 执行记录ID
     */
    public $TaskId;

    /**
     * @var integer 必须原样使用 Context 为当前 TaskId 返回的值，不能由前端计算或跨 execution 复用 从 0 开始，与其它接口响应中从 1 开始的 ModelIndex 不是同一口径
     */
    public $ModelIndex;

    /**
     * @var array 该模型要查询的评测项与指标范围
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EvaluationSetSelections;

    /**
     * @param string $TaskId 执行记录ID
     * @param integer $ModelIndex 必须原样使用 Context 为当前 TaskId 返回的值，不能由前端计算或跨 execution 复用 从 0 开始，与其它接口响应中从 1 开始的 ModelIndex 不是同一口径
     * @param array $EvaluationSetSelections 该模型要查询的评测项与指标范围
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
        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("ModelIndex",$param) and $param["ModelIndex"] !== null) {
            $this->ModelIndex = $param["ModelIndex"];
        }

        if (array_key_exists("EvaluationSetSelections",$param) and $param["EvaluationSetSelections"] !== null) {
            $this->EvaluationSetSelections = [];
            foreach ($param["EvaluationSetSelections"] as $key => $value){
                $obj = new ComparisonEvaluationSetSelection();
                $obj->deserialize($value);
                array_push($this->EvaluationSetSelections, $obj);
            }
        }
    }
}
