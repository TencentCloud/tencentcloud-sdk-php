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
 * EvaluationSummary
 *
 * @method string getTaskId() 获取任务id
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTaskId(string $TaskId) 设置任务id
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getEvaluationType() 获取评测类型
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEvaluationType(string $EvaluationType) 设置评测类型
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCreateTime() 获取创建时间
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCreateTime(string $CreateTime) 设置创建时间
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getObjectiveMetrics() 获取客观评测指标
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setObjectiveMetrics(array $ObjectiveMetrics) 设置客观评测指标
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getSubjectiveMetrics() 获取主观评测指标
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSubjectiveMetrics(array $SubjectiveMetrics) 设置主观评测指标
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTaskName() 获取评测名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTaskName(string $TaskName) 设置评测名称
注意：此字段可能返回 null，表示取不到有效值。
 */
class EvaluationSummary extends AbstractModel
{
    /**
     * @var string 任务id
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TaskId;

    /**
     * @var string 评测类型
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EvaluationType;

    /**
     * @var string 创建时间
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CreateTime;

    /**
     * @var array 客观评测指标
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ObjectiveMetrics;

    /**
     * @var array 主观评测指标
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SubjectiveMetrics;

    /**
     * @var string 评测名称
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TaskName;

    /**
     * @param string $TaskId 任务id
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $EvaluationType 评测类型
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CreateTime 创建时间
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $ObjectiveMetrics 客观评测指标
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $SubjectiveMetrics 主观评测指标
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TaskName 评测名称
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

        if (array_key_exists("EvaluationType",$param) and $param["EvaluationType"] !== null) {
            $this->EvaluationType = $param["EvaluationType"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("ObjectiveMetrics",$param) and $param["ObjectiveMetrics"] !== null) {
            $this->ObjectiveMetrics = [];
            foreach ($param["ObjectiveMetrics"] as $key => $value){
                $obj = new ObjectiveMetric();
                $obj->deserialize($value);
                array_push($this->ObjectiveMetrics, $obj);
            }
        }

        if (array_key_exists("SubjectiveMetrics",$param) and $param["SubjectiveMetrics"] !== null) {
            $this->SubjectiveMetrics = [];
            foreach ($param["SubjectiveMetrics"] as $key => $value){
                $obj = new SubjectiveMetric();
                $obj->deserialize($value);
                array_push($this->SubjectiveMetrics, $obj);
            }
        }

        if (array_key_exists("TaskName",$param) and $param["TaskName"] !== null) {
            $this->TaskName = $param["TaskName"];
        }
    }
}
