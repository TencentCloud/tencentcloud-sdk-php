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
 * 自动评测复用候选
 *
 * @method string getMainTaskId() 获取逻辑任务 ID
 * @method void setMainTaskId(string $MainTaskId) 设置逻辑任务 ID
 * @method string getTaskId() 获取执行记录 ID（execution id）
 * @method void setTaskId(string $TaskId) 设置执行记录 ID（execution id）
 * @method string getTaskName() 获取逻辑任务名称
 * @method void setTaskName(string $TaskName) 设置逻辑任务名称
 * @method string getModelName() 获取命中的模型名
 * @method void setModelName(string $ModelName) 设置命中的模型名
 * @method string getDatasetName() 获取命中的数据集名
 * @method void setDatasetName(string $DatasetName) 设置命中的数据集名
 * @method string getStatus() 获取execution 状态
 * @method void setStatus(string $Status) 设置execution 状态
 * @method string getCreateTime() 获取execution 创建时间，RFC3339
 * @method void setCreateTime(string $CreateTime) 设置execution 创建时间，RFC3339
 * @method string getEndTime() 获取execution 完成时间，RFC3339；未终态时为空
 * @method void setEndTime(string $EndTime) 设置execution 完成时间，RFC3339；未终态时为空
 * @method integer getExecutionSeq() 获取execution 序号
 * @method void setExecutionSeq(integer $ExecutionSeq) 设置execution 序号
 * @method boolean getIsLatest() 获取是否为当前逻辑任务的最新 execution
 * @method void setIsLatest(boolean $IsLatest) 设置是否为当前逻辑任务的最新 execution
 * @method array getAttachments() 获取该 execution 在该模型和数据集下可复用的指标
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAttachments(array $Attachments) 设置该 execution 在该模型和数据集下可复用的指标
注意：此字段可能返回 null，表示取不到有效值。
 */
class ObjectiveEvaluationReuseCandidate extends AbstractModel
{
    /**
     * @var string 逻辑任务 ID
     */
    public $MainTaskId;

    /**
     * @var string 执行记录 ID（execution id）
     */
    public $TaskId;

    /**
     * @var string 逻辑任务名称
     */
    public $TaskName;

    /**
     * @var string 命中的模型名
     */
    public $ModelName;

    /**
     * @var string 命中的数据集名
     */
    public $DatasetName;

    /**
     * @var string execution 状态
     */
    public $Status;

    /**
     * @var string execution 创建时间，RFC3339
     */
    public $CreateTime;

    /**
     * @var string execution 完成时间，RFC3339；未终态时为空
     */
    public $EndTime;

    /**
     * @var integer execution 序号
     */
    public $ExecutionSeq;

    /**
     * @var boolean 是否为当前逻辑任务的最新 execution
     */
    public $IsLatest;

    /**
     * @var array 该 execution 在该模型和数据集下可复用的指标
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Attachments;

    /**
     * @param string $MainTaskId 逻辑任务 ID
     * @param string $TaskId 执行记录 ID（execution id）
     * @param string $TaskName 逻辑任务名称
     * @param string $ModelName 命中的模型名
     * @param string $DatasetName 命中的数据集名
     * @param string $Status execution 状态
     * @param string $CreateTime execution 创建时间，RFC3339
     * @param string $EndTime execution 完成时间，RFC3339；未终态时为空
     * @param integer $ExecutionSeq execution 序号
     * @param boolean $IsLatest 是否为当前逻辑任务的最新 execution
     * @param array $Attachments 该 execution 在该模型和数据集下可复用的指标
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
        if (array_key_exists("MainTaskId",$param) and $param["MainTaskId"] !== null) {
            $this->MainTaskId = $param["MainTaskId"];
        }

        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("TaskName",$param) and $param["TaskName"] !== null) {
            $this->TaskName = $param["TaskName"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("DatasetName",$param) and $param["DatasetName"] !== null) {
            $this->DatasetName = $param["DatasetName"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("ExecutionSeq",$param) and $param["ExecutionSeq"] !== null) {
            $this->ExecutionSeq = $param["ExecutionSeq"];
        }

        if (array_key_exists("IsLatest",$param) and $param["IsLatest"] !== null) {
            $this->IsLatest = $param["IsLatest"];
        }

        if (array_key_exists("Attachments",$param) and $param["Attachments"] !== null) {
            $this->Attachments = [];
            foreach ($param["Attachments"] as $key => $value){
                $obj = new EvaluationEventAttachment();
                $obj->deserialize($value);
                array_push($this->Attachments, $obj);
            }
        }
    }
}
