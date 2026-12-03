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
 * 可选执行记录的元信息；同一模型在不同执行记录中的模型下标可以不同
 *
 * @method string getTaskId() 获取执行记录ID
 * @method void setTaskId(string $TaskId) 设置执行记录ID
 * @method string getMainTaskId() 获取该执行记录所属的逻辑任务ID
 * @method void setMainTaskId(string $MainTaskId) 设置该执行记录所属的逻辑任务ID
 * @method integer getModelIndex() 获取是该 TaskId 中的模型下标，从 0 开始 同一模型在不同 execution 中的下标可以不同，前端必须原样回传，不能跨 execution 复用 与其它接口响应中从 1 开始的 ModelIndex 不是同一口径
 * @method void setModelIndex(integer $ModelIndex) 设置是该 TaskId 中的模型下标，从 0 开始 同一模型在不同 execution 中的下标可以不同，前端必须原样回传，不能跨 execution 复用 与其它接口响应中从 1 开始的 ModelIndex 不是同一口径
 * @method ComparisonModelIdentity getModel() 获取该执行记录中这个下标对应的模型身份
 * @method void setModel(ComparisonModelIdentity $Model) 设置该执行记录中这个下标对应的模型身份
 * @method string getCategory() 获取评测类别，QUALITY 为效果评测、EFFICIENCY 为性能评测
 * @method void setCategory(string $Category) 设置评测类别，QUALITY 为效果评测、EFFICIENCY 为性能评测
 * @method string getEvaluationTemplateId() 获取该执行记录使用的评测模板ID
 * @method void setEvaluationTemplateId(string $EvaluationTemplateId) 设置该执行记录使用的评测模板ID
 * @method string getEvaluationTemplateName() 获取评测模板名称快照，查不到时为空，由前端退回展示模板ID
 * @method void setEvaluationTemplateName(string $EvaluationTemplateName) 设置评测模板名称快照，查不到时为空，由前端退回展示模板ID
 * @method string getTaskName() 获取任务名称
 * @method void setTaskName(string $TaskName) 设置任务名称
 * @method string getEndTime() 获取执行记录结束时间
 * @method void setEndTime(string $EndTime) 设置执行记录结束时间
 * @method integer getExecutionSeq() 获取逻辑任务内的执行序号，从 1 开始
 * @method void setExecutionSeq(integer $ExecutionSeq) 设置逻辑任务内的执行序号，从 1 开始
 */
class ComparisonTaskOption extends AbstractModel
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
     * @var integer 是该 TaskId 中的模型下标，从 0 开始 同一模型在不同 execution 中的下标可以不同，前端必须原样回传，不能跨 execution 复用 与其它接口响应中从 1 开始的 ModelIndex 不是同一口径
     */
    public $ModelIndex;

    /**
     * @var ComparisonModelIdentity 该执行记录中这个下标对应的模型身份
     */
    public $Model;

    /**
     * @var string 评测类别，QUALITY 为效果评测、EFFICIENCY 为性能评测
     */
    public $Category;

    /**
     * @var string 该执行记录使用的评测模板ID
     */
    public $EvaluationTemplateId;

    /**
     * @var string 评测模板名称快照，查不到时为空，由前端退回展示模板ID
     */
    public $EvaluationTemplateName;

    /**
     * @var string 任务名称
     */
    public $TaskName;

    /**
     * @var string 执行记录结束时间
     */
    public $EndTime;

    /**
     * @var integer 逻辑任务内的执行序号，从 1 开始
     */
    public $ExecutionSeq;

    /**
     * @param string $TaskId 执行记录ID
     * @param string $MainTaskId 该执行记录所属的逻辑任务ID
     * @param integer $ModelIndex 是该 TaskId 中的模型下标，从 0 开始 同一模型在不同 execution 中的下标可以不同，前端必须原样回传，不能跨 execution 复用 与其它接口响应中从 1 开始的 ModelIndex 不是同一口径
     * @param ComparisonModelIdentity $Model 该执行记录中这个下标对应的模型身份
     * @param string $Category 评测类别，QUALITY 为效果评测、EFFICIENCY 为性能评测
     * @param string $EvaluationTemplateId 该执行记录使用的评测模板ID
     * @param string $EvaluationTemplateName 评测模板名称快照，查不到时为空，由前端退回展示模板ID
     * @param string $TaskName 任务名称
     * @param string $EndTime 执行记录结束时间
     * @param integer $ExecutionSeq 逻辑任务内的执行序号，从 1 开始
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

        if (array_key_exists("Category",$param) and $param["Category"] !== null) {
            $this->Category = $param["Category"];
        }

        if (array_key_exists("EvaluationTemplateId",$param) and $param["EvaluationTemplateId"] !== null) {
            $this->EvaluationTemplateId = $param["EvaluationTemplateId"];
        }

        if (array_key_exists("EvaluationTemplateName",$param) and $param["EvaluationTemplateName"] !== null) {
            $this->EvaluationTemplateName = $param["EvaluationTemplateName"];
        }

        if (array_key_exists("TaskName",$param) and $param["TaskName"] !== null) {
            $this->TaskName = $param["TaskName"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("ExecutionSeq",$param) and $param["ExecutionSeq"] !== null) {
            $this->ExecutionSeq = $param["ExecutionSeq"];
        }
    }
}
