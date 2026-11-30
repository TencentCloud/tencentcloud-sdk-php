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
namespace TencentCloud\Mps\V20190612\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ResetWorkflow请求参数结构体
 *
 * @method integer getWorkflowId() 获取<p>工作流 ID。</p>
 * @method void setWorkflowId(integer $WorkflowId) 设置<p>工作流 ID。</p>
 * @method string getWorkflowName() 获取<p>工作流名称，最多128字符。同一个用户该名称唯一。</p>
 * @method void setWorkflowName(string $WorkflowName) 设置<p>工作流名称，最多128字符。同一个用户该名称唯一。</p>
 * @method WorkflowTrigger getTrigger() 获取<p>工作流绑定的触发规则，当上传视频命中该规则到该对象时即触发工作流。</p>
 * @method void setTrigger(WorkflowTrigger $Trigger) 设置<p>工作流绑定的触发规则，当上传视频命中该规则到该对象时即触发工作流。</p>
 * @method TaskOutputStorage getOutputStorage() 获取<p>视频处理的文件输出配置。不填则继承 Trigger 中的存储位置。</p>
 * @method void setOutputStorage(TaskOutputStorage $OutputStorage) 设置<p>视频处理的文件输出配置。不填则继承 Trigger 中的存储位置。</p>
 * @method string getOutputDir() 获取<p>视频处理生成的文件输出的目标目录，必须以 / 开头和结尾，如<code>/movie/201907/</code>。<br>如果不填，表示与触发文件所在的目录一致，即<code>{inputDir}</code>。</p>
 * @method void setOutputDir(string $OutputDir) 设置<p>视频处理生成的文件输出的目标目录，必须以 / 开头和结尾，如<code>/movie/201907/</code>。<br>如果不填，表示与触发文件所在的目录一致，即<code>{inputDir}</code>。</p>
 * @method MediaProcessTaskInput getMediaProcessTask() 获取<p>视频处理类型任务参数。</p>
 * @method void setMediaProcessTask(MediaProcessTaskInput $MediaProcessTask) 设置<p>视频处理类型任务参数。</p>
 * @method AiContentReviewTaskInput getAiContentReviewTask() 获取<p>视频内容审核类型任务参数。</p>
 * @method void setAiContentReviewTask(AiContentReviewTaskInput $AiContentReviewTask) 设置<p>视频内容审核类型任务参数。</p>
 * @method AiAnalysisTaskInput getAiAnalysisTask() 获取<p>视频内容分析类型任务参数。</p>
 * @method void setAiAnalysisTask(AiAnalysisTaskInput $AiAnalysisTask) 设置<p>视频内容分析类型任务参数。</p>
 * @method AiRecognitionTaskInput getAiRecognitionTask() 获取<p>视频内容识别类型任务参数。</p>
 * @method void setAiRecognitionTask(AiRecognitionTaskInput $AiRecognitionTask) 设置<p>视频内容识别类型任务参数。</p>
 * @method integer getTaskPriority() 获取<p>工作流的优先级，数值越大优先级越高，取值范围是 -10 到 10，不填代表 0。</p>
 * @method void setTaskPriority(integer $TaskPriority) 设置<p>工作流的优先级，数值越大优先级越高，取值范围是 -10 到 10，不填代表 0。</p>
 * @method TaskNotifyConfig getTaskNotifyConfig() 获取<p>任务的事件通知信息，不填代表不获取事件通知。</p>
 * @method void setTaskNotifyConfig(TaskNotifyConfig $TaskNotifyConfig) 设置<p>任务的事件通知信息，不填代表不获取事件通知。</p>
 */
class ResetWorkflowRequest extends AbstractModel
{
    /**
     * @var integer <p>工作流 ID。</p>
     */
    public $WorkflowId;

    /**
     * @var string <p>工作流名称，最多128字符。同一个用户该名称唯一。</p>
     */
    public $WorkflowName;

    /**
     * @var WorkflowTrigger <p>工作流绑定的触发规则，当上传视频命中该规则到该对象时即触发工作流。</p>
     */
    public $Trigger;

    /**
     * @var TaskOutputStorage <p>视频处理的文件输出配置。不填则继承 Trigger 中的存储位置。</p>
     */
    public $OutputStorage;

    /**
     * @var string <p>视频处理生成的文件输出的目标目录，必须以 / 开头和结尾，如<code>/movie/201907/</code>。<br>如果不填，表示与触发文件所在的目录一致，即<code>{inputDir}</code>。</p>
     */
    public $OutputDir;

    /**
     * @var MediaProcessTaskInput <p>视频处理类型任务参数。</p>
     */
    public $MediaProcessTask;

    /**
     * @var AiContentReviewTaskInput <p>视频内容审核类型任务参数。</p>
     */
    public $AiContentReviewTask;

    /**
     * @var AiAnalysisTaskInput <p>视频内容分析类型任务参数。</p>
     */
    public $AiAnalysisTask;

    /**
     * @var AiRecognitionTaskInput <p>视频内容识别类型任务参数。</p>
     */
    public $AiRecognitionTask;

    /**
     * @var integer <p>工作流的优先级，数值越大优先级越高，取值范围是 -10 到 10，不填代表 0。</p>
     */
    public $TaskPriority;

    /**
     * @var TaskNotifyConfig <p>任务的事件通知信息，不填代表不获取事件通知。</p>
     */
    public $TaskNotifyConfig;

    /**
     * @param integer $WorkflowId <p>工作流 ID。</p>
     * @param string $WorkflowName <p>工作流名称，最多128字符。同一个用户该名称唯一。</p>
     * @param WorkflowTrigger $Trigger <p>工作流绑定的触发规则，当上传视频命中该规则到该对象时即触发工作流。</p>
     * @param TaskOutputStorage $OutputStorage <p>视频处理的文件输出配置。不填则继承 Trigger 中的存储位置。</p>
     * @param string $OutputDir <p>视频处理生成的文件输出的目标目录，必须以 / 开头和结尾，如<code>/movie/201907/</code>。<br>如果不填，表示与触发文件所在的目录一致，即<code>{inputDir}</code>。</p>
     * @param MediaProcessTaskInput $MediaProcessTask <p>视频处理类型任务参数。</p>
     * @param AiContentReviewTaskInput $AiContentReviewTask <p>视频内容审核类型任务参数。</p>
     * @param AiAnalysisTaskInput $AiAnalysisTask <p>视频内容分析类型任务参数。</p>
     * @param AiRecognitionTaskInput $AiRecognitionTask <p>视频内容识别类型任务参数。</p>
     * @param integer $TaskPriority <p>工作流的优先级，数值越大优先级越高，取值范围是 -10 到 10，不填代表 0。</p>
     * @param TaskNotifyConfig $TaskNotifyConfig <p>任务的事件通知信息，不填代表不获取事件通知。</p>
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
        if (array_key_exists("WorkflowId",$param) and $param["WorkflowId"] !== null) {
            $this->WorkflowId = $param["WorkflowId"];
        }

        if (array_key_exists("WorkflowName",$param) and $param["WorkflowName"] !== null) {
            $this->WorkflowName = $param["WorkflowName"];
        }

        if (array_key_exists("Trigger",$param) and $param["Trigger"] !== null) {
            $this->Trigger = new WorkflowTrigger();
            $this->Trigger->deserialize($param["Trigger"]);
        }

        if (array_key_exists("OutputStorage",$param) and $param["OutputStorage"] !== null) {
            $this->OutputStorage = new TaskOutputStorage();
            $this->OutputStorage->deserialize($param["OutputStorage"]);
        }

        if (array_key_exists("OutputDir",$param) and $param["OutputDir"] !== null) {
            $this->OutputDir = $param["OutputDir"];
        }

        if (array_key_exists("MediaProcessTask",$param) and $param["MediaProcessTask"] !== null) {
            $this->MediaProcessTask = new MediaProcessTaskInput();
            $this->MediaProcessTask->deserialize($param["MediaProcessTask"]);
        }

        if (array_key_exists("AiContentReviewTask",$param) and $param["AiContentReviewTask"] !== null) {
            $this->AiContentReviewTask = new AiContentReviewTaskInput();
            $this->AiContentReviewTask->deserialize($param["AiContentReviewTask"]);
        }

        if (array_key_exists("AiAnalysisTask",$param) and $param["AiAnalysisTask"] !== null) {
            $this->AiAnalysisTask = new AiAnalysisTaskInput();
            $this->AiAnalysisTask->deserialize($param["AiAnalysisTask"]);
        }

        if (array_key_exists("AiRecognitionTask",$param) and $param["AiRecognitionTask"] !== null) {
            $this->AiRecognitionTask = new AiRecognitionTaskInput();
            $this->AiRecognitionTask->deserialize($param["AiRecognitionTask"]);
        }

        if (array_key_exists("TaskPriority",$param) and $param["TaskPriority"] !== null) {
            $this->TaskPriority = $param["TaskPriority"];
        }

        if (array_key_exists("TaskNotifyConfig",$param) and $param["TaskNotifyConfig"] !== null) {
            $this->TaskNotifyConfig = new TaskNotifyConfig();
            $this->TaskNotifyConfig->deserialize($param["TaskNotifyConfig"]);
        }
    }
}
