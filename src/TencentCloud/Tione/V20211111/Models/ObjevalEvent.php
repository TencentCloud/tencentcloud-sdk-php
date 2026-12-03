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
 * 评测详细进度
 *
 * @method string getSubject() 获取<p>// Subject 事件主题：<br>// <code>MODEL_DEPLOYMENT</code>: 模型部署 -&gt; 列表页<br>// <code>MODEL</code>: 评测当前模型 -&gt; 结果页<br>// <code>MODEL_DATASET</code>: 评测当前数据集 -&gt; 列表页 + 结果页</p>
 * @method void setSubject(string $Subject) 设置<p>// Subject 事件主题：<br>// <code>MODEL_DEPLOYMENT</code>: 模型部署 -&gt; 列表页<br>// <code>MODEL</code>: 评测当前模型 -&gt; 结果页<br>// <code>MODEL_DATASET</code>: 评测当前数据集 -&gt; 列表页 + 结果页</p>
 * @method string getStatus() 获取<p>状态</p>
 * @method void setStatus(string $Status) 设置<p>状态</p>
 * @method integer getModelIndex() 获取<p>关于哪个模型（从 1 开始）</p>
 * @method void setModelIndex(integer $ModelIndex) 设置<p>关于哪个模型（从 1 开始）</p>
 * @method integer getDatasetIndex() 获取<p>关于哪个评测集（从 1 开始）</p>
 * @method void setDatasetIndex(integer $DatasetIndex) 设置<p>关于哪个评测集（从 1 开始）</p>
 * @method integer getTotalCount() 获取<p>进度的总量</p>
 * @method void setTotalCount(integer $TotalCount) 设置<p>进度的总量</p>
 * @method integer getFinishedCount() 获取<p>进度的已完成量</p>
 * @method void setFinishedCount(integer $FinishedCount) 设置<p>进度的已完成量</p>
 * @method string getStartTime() 获取<p>事件开始时间</p>
 * @method void setStartTime(string $StartTime) 设置<p>事件开始时间</p>
 * @method string getEndTime() 获取<p>事件结束时间</p>
 * @method void setEndTime(string $EndTime) 设置<p>事件结束时间</p>
 * @method integer getDurationInSeconds() 获取<p>已持续时长（秒）</p>
 * @method void setDurationInSeconds(integer $DurationInSeconds) 设置<p>已持续时长（秒）</p>
 * @method integer getRemainingDurationInSeconds() 获取<p>预估剩余时长（秒）</p>
 * @method void setRemainingDurationInSeconds(integer $RemainingDurationInSeconds) 设置<p>预估剩余时长（秒）</p>
 * @method array getAttachments() 获取<p>评测时间附属信息</p>
 * @method void setAttachments(array $Attachments) 设置<p>评测时间附属信息</p>
 * @method SimpleCFSConfig getDataset() 获取<p>评测集</p>
 * @method void setDataset(SimpleCFSConfig $Dataset) 设置<p>评测集</p>
 * @method integer getJudgedCount() 获取<p>客观评测用户自定义评测集裁判员模型打分进度</p>
 * @method void setJudgedCount(integer $JudgedCount) 设置<p>客观评测用户自定义评测集裁判员模型打分进度</p>
 * @method integer getInferenceFailureCount() 获取<p>推理失败数量</p>
 * @method void setInferenceFailureCount(integer $InferenceFailureCount) 设置<p>推理失败数量</p>
 * @method integer getJudgingFailureCount() 获取<p>打分失败数量</p>
 * @method void setJudgingFailureCount(integer $JudgingFailureCount) 设置<p>打分失败数量</p>
 * @method string getJobMode() 获取<p>评测运行的模式</p>
 * @method void setJobMode(string $JobMode) 设置<p>评测运行的模式</p>
 * @method EvalModel getModel() 获取<p>评测相关的模型</p>
 * @method void setModel(EvalModel $Model) 设置<p>评测相关的模型</p>
 * @method string getFailureCode() 获取<p>失败原因错误码；Status 为 PENDING 时可能承载排队原因对应的错误码；空字符串表示无</p>
 * @method void setFailureCode(string $FailureCode) 设置<p>失败原因错误码；Status 为 PENDING 时可能承载排队原因对应的错误码；空字符串表示无</p>
 * @method string getFailureReason() 获取<p>失败原因；Status 为 PENDING 时可能承载排队原因；空字符串表示无</p>
 * @method void setFailureReason(string $FailureReason) 设置<p>失败原因；Status 为 PENDING 时可能承载排队原因；空字符串表示无</p>
 */
class ObjevalEvent extends AbstractModel
{
    /**
     * @var string <p>// Subject 事件主题：<br>// <code>MODEL_DEPLOYMENT</code>: 模型部署 -&gt; 列表页<br>// <code>MODEL</code>: 评测当前模型 -&gt; 结果页<br>// <code>MODEL_DATASET</code>: 评测当前数据集 -&gt; 列表页 + 结果页</p>
     */
    public $Subject;

    /**
     * @var string <p>状态</p>
     */
    public $Status;

    /**
     * @var integer <p>关于哪个模型（从 1 开始）</p>
     */
    public $ModelIndex;

    /**
     * @var integer <p>关于哪个评测集（从 1 开始）</p>
     */
    public $DatasetIndex;

    /**
     * @var integer <p>进度的总量</p>
     */
    public $TotalCount;

    /**
     * @var integer <p>进度的已完成量</p>
     */
    public $FinishedCount;

    /**
     * @var string <p>事件开始时间</p>
     */
    public $StartTime;

    /**
     * @var string <p>事件结束时间</p>
     */
    public $EndTime;

    /**
     * @var integer <p>已持续时长（秒）</p>
     */
    public $DurationInSeconds;

    /**
     * @var integer <p>预估剩余时长（秒）</p>
     */
    public $RemainingDurationInSeconds;

    /**
     * @var array <p>评测时间附属信息</p>
     */
    public $Attachments;

    /**
     * @var SimpleCFSConfig <p>评测集</p>
     */
    public $Dataset;

    /**
     * @var integer <p>客观评测用户自定义评测集裁判员模型打分进度</p>
     */
    public $JudgedCount;

    /**
     * @var integer <p>推理失败数量</p>
     */
    public $InferenceFailureCount;

    /**
     * @var integer <p>打分失败数量</p>
     */
    public $JudgingFailureCount;

    /**
     * @var string <p>评测运行的模式</p>
     */
    public $JobMode;

    /**
     * @var EvalModel <p>评测相关的模型</p>
     */
    public $Model;

    /**
     * @var string <p>失败原因错误码；Status 为 PENDING 时可能承载排队原因对应的错误码；空字符串表示无</p>
     */
    public $FailureCode;

    /**
     * @var string <p>失败原因；Status 为 PENDING 时可能承载排队原因；空字符串表示无</p>
     */
    public $FailureReason;

    /**
     * @param string $Subject <p>// Subject 事件主题：<br>// <code>MODEL_DEPLOYMENT</code>: 模型部署 -&gt; 列表页<br>// <code>MODEL</code>: 评测当前模型 -&gt; 结果页<br>// <code>MODEL_DATASET</code>: 评测当前数据集 -&gt; 列表页 + 结果页</p>
     * @param string $Status <p>状态</p>
     * @param integer $ModelIndex <p>关于哪个模型（从 1 开始）</p>
     * @param integer $DatasetIndex <p>关于哪个评测集（从 1 开始）</p>
     * @param integer $TotalCount <p>进度的总量</p>
     * @param integer $FinishedCount <p>进度的已完成量</p>
     * @param string $StartTime <p>事件开始时间</p>
     * @param string $EndTime <p>事件结束时间</p>
     * @param integer $DurationInSeconds <p>已持续时长（秒）</p>
     * @param integer $RemainingDurationInSeconds <p>预估剩余时长（秒）</p>
     * @param array $Attachments <p>评测时间附属信息</p>
     * @param SimpleCFSConfig $Dataset <p>评测集</p>
     * @param integer $JudgedCount <p>客观评测用户自定义评测集裁判员模型打分进度</p>
     * @param integer $InferenceFailureCount <p>推理失败数量</p>
     * @param integer $JudgingFailureCount <p>打分失败数量</p>
     * @param string $JobMode <p>评测运行的模式</p>
     * @param EvalModel $Model <p>评测相关的模型</p>
     * @param string $FailureCode <p>失败原因错误码；Status 为 PENDING 时可能承载排队原因对应的错误码；空字符串表示无</p>
     * @param string $FailureReason <p>失败原因；Status 为 PENDING 时可能承载排队原因；空字符串表示无</p>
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
        if (array_key_exists("Subject",$param) and $param["Subject"] !== null) {
            $this->Subject = $param["Subject"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("ModelIndex",$param) and $param["ModelIndex"] !== null) {
            $this->ModelIndex = $param["ModelIndex"];
        }

        if (array_key_exists("DatasetIndex",$param) and $param["DatasetIndex"] !== null) {
            $this->DatasetIndex = $param["DatasetIndex"];
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("FinishedCount",$param) and $param["FinishedCount"] !== null) {
            $this->FinishedCount = $param["FinishedCount"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("DurationInSeconds",$param) and $param["DurationInSeconds"] !== null) {
            $this->DurationInSeconds = $param["DurationInSeconds"];
        }

        if (array_key_exists("RemainingDurationInSeconds",$param) and $param["RemainingDurationInSeconds"] !== null) {
            $this->RemainingDurationInSeconds = $param["RemainingDurationInSeconds"];
        }

        if (array_key_exists("Attachments",$param) and $param["Attachments"] !== null) {
            $this->Attachments = [];
            foreach ($param["Attachments"] as $key => $value){
                $obj = new EvaluationEventAttachment();
                $obj->deserialize($value);
                array_push($this->Attachments, $obj);
            }
        }

        if (array_key_exists("Dataset",$param) and $param["Dataset"] !== null) {
            $this->Dataset = new SimpleCFSConfig();
            $this->Dataset->deserialize($param["Dataset"]);
        }

        if (array_key_exists("JudgedCount",$param) and $param["JudgedCount"] !== null) {
            $this->JudgedCount = $param["JudgedCount"];
        }

        if (array_key_exists("InferenceFailureCount",$param) and $param["InferenceFailureCount"] !== null) {
            $this->InferenceFailureCount = $param["InferenceFailureCount"];
        }

        if (array_key_exists("JudgingFailureCount",$param) and $param["JudgingFailureCount"] !== null) {
            $this->JudgingFailureCount = $param["JudgingFailureCount"];
        }

        if (array_key_exists("JobMode",$param) and $param["JobMode"] !== null) {
            $this->JobMode = $param["JobMode"];
        }

        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = new EvalModel();
            $this->Model->deserialize($param["Model"]);
        }

        if (array_key_exists("FailureCode",$param) and $param["FailureCode"] !== null) {
            $this->FailureCode = $param["FailureCode"];
        }

        if (array_key_exists("FailureReason",$param) and $param["FailureReason"] !== null) {
            $this->FailureReason = $param["FailureReason"];
        }
    }
}
