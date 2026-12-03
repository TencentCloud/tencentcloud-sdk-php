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
 * 单个执行记录中单个模型的对比结果
 *
 * @method string getTaskId() 获取执行记录ID
 * @method void setTaskId(string $TaskId) 设置执行记录ID
 * @method string getMainTaskId() 获取该执行记录所属的逻辑任务ID
 * @method void setMainTaskId(string $MainTaskId) 设置该执行记录所属的逻辑任务ID
 * @method integer getModelIndex() 获取该执行记录中的模型下标，从 0 开始，与请求原样对应
 * @method void setModelIndex(integer $ModelIndex) 设置该执行记录中的模型下标，从 0 开始，与请求原样对应
 * @method ComparisonModelIdentity getModel() 获取该下标对应的模型身份
 * @method void setModel(ComparisonModelIdentity $Model) 设置该下标对应的模型身份
 * @method array getEvaluationSetResults() 获取按评测项组织的指标结果
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEvaluationSetResults(array $EvaluationSetResults) 设置按评测项组织的指标结果
注意：此字段可能返回 null，表示取不到有效值。
 */
class ComparisonTaskResult extends AbstractModel
{
    /**
     * @var string 执行记录ID
     */
    public $TaskId;

    /**
     * @var string 该执行记录所属的逻辑任务ID
     */
    public $MainTaskId;

    /**
     * @var integer 该执行记录中的模型下标，从 0 开始，与请求原样对应
     */
    public $ModelIndex;

    /**
     * @var ComparisonModelIdentity 该下标对应的模型身份
     */
    public $Model;

    /**
     * @var array 按评测项组织的指标结果
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EvaluationSetResults;

    /**
     * @param string $TaskId 执行记录ID
     * @param string $MainTaskId 该执行记录所属的逻辑任务ID
     * @param integer $ModelIndex 该执行记录中的模型下标，从 0 开始，与请求原样对应
     * @param ComparisonModelIdentity $Model 该下标对应的模型身份
     * @param array $EvaluationSetResults 按评测项组织的指标结果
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

        if (array_key_exists("MainTaskId",$param) and $param["MainTaskId"] !== null) {
            $this->MainTaskId = $param["MainTaskId"];
        }

        if (array_key_exists("ModelIndex",$param) and $param["ModelIndex"] !== null) {
            $this->ModelIndex = $param["ModelIndex"];
        }

        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = new ComparisonModelIdentity();
            $this->Model->deserialize($param["Model"]);
        }

        if (array_key_exists("EvaluationSetResults",$param) and $param["EvaluationSetResults"] !== null) {
            $this->EvaluationSetResults = [];
            foreach ($param["EvaluationSetResults"] as $key => $value){
                $obj = new ComparisonEvaluationSetResult();
                $obj->deserialize($value);
                array_push($this->EvaluationSetResults, $obj);
            }
        }
    }
}
