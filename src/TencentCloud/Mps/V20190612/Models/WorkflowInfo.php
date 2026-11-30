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
 * 工作流信息详情。
 *
 * @method integer getWorkflowId() 获取<p>工作流 ID。</p>
 * @method void setWorkflowId(integer $WorkflowId) 设置<p>工作流 ID。</p>
 * @method string getWorkflowName() 获取<p>工作流名称。</p>
 * @method void setWorkflowName(string $WorkflowName) 设置<p>工作流名称。</p>
 * @method string getStatus() 获取<p>工作流状态，取值范围：</p><li>Enabled：已启用，</li><li>Disabled：已禁用。</li>
 * @method void setStatus(string $Status) 设置<p>工作流状态，取值范围：</p><li>Enabled：已启用，</li><li>Disabled：已禁用。</li>
 * @method WorkflowTrigger getTrigger() 获取<p>工作流绑定的输入规则，当上传视频命中该规则到该对象时即触发工作流。</p>
 * @method void setTrigger(WorkflowTrigger $Trigger) 设置<p>工作流绑定的输入规则，当上传视频命中该规则到该对象时即触发工作流。</p>
 * @method TaskOutputStorage getOutputStorage() 获取<p>媒体处理的文件输出存储位置。</p>
 * @method void setOutputStorage(TaskOutputStorage $OutputStorage) 设置<p>媒体处理的文件输出存储位置。</p>
 * @method MediaProcessTaskInput getMediaProcessTask() 获取<p>媒体处理类型任务参数。</p>
 * @method void setMediaProcessTask(MediaProcessTaskInput $MediaProcessTask) 设置<p>媒体处理类型任务参数。</p>
 * @method AiContentReviewTaskInput getAiContentReviewTask() 获取<p>视频内容审核类型任务参数。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAiContentReviewTask(AiContentReviewTaskInput $AiContentReviewTask) 设置<p>视频内容审核类型任务参数。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method AiAnalysisTaskInput getAiAnalysisTask() 获取<p>视频内容分析类型任务参数。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAiAnalysisTask(AiAnalysisTaskInput $AiAnalysisTask) 设置<p>视频内容分析类型任务参数。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method AiRecognitionTaskInput getAiRecognitionTask() 获取<p>视频内容识别类型任务参数。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAiRecognitionTask(AiRecognitionTaskInput $AiRecognitionTask) 设置<p>视频内容识别类型任务参数。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method TaskNotifyConfig getTaskNotifyConfig() 获取<p>任务的事件通知信息，不填代表不获取事件通知。</p>
 * @method void setTaskNotifyConfig(TaskNotifyConfig $TaskNotifyConfig) 设置<p>任务的事件通知信息，不填代表不获取事件通知。</p>
 * @method integer getTaskPriority() 获取<p>任务流的优先级，数值越大优先级越高，取值范围是 -10 到 10，不填代表 0。</p>
 * @method void setTaskPriority(integer $TaskPriority) 设置<p>任务流的优先级，数值越大优先级越高，取值范围是 -10 到 10，不填代表 0。</p>
 * @method string getOutputDir() 获取<p>媒体处理生成的文件输出的目标目录，如<code>/movie/201907/</code>。</p>
 * @method void setOutputDir(string $OutputDir) 设置<p>媒体处理生成的文件输出的目标目录，如<code>/movie/201907/</code>。</p>
 * @method string getCreateTime() 获取<p>工作流创建时间，使用 <a href="https://cloud.tencent.com/document/product/862/37710#52">ISO 日期格式</a>。</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>工作流创建时间，使用 <a href="https://cloud.tencent.com/document/product/862/37710#52">ISO 日期格式</a>。</p>
 * @method string getUpdateTime() 获取<p>工作流最后修改时间，使用 <a href="https://cloud.tencent.com/document/product/862/37710#52">ISO 日期格式</a>。</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>工作流最后修改时间，使用 <a href="https://cloud.tencent.com/document/product/862/37710#52">ISO 日期格式</a>。</p>
 */
class WorkflowInfo extends AbstractModel
{
    /**
     * @var integer <p>工作流 ID。</p>
     */
    public $WorkflowId;

    /**
     * @var string <p>工作流名称。</p>
     */
    public $WorkflowName;

    /**
     * @var string <p>工作流状态，取值范围：</p><li>Enabled：已启用，</li><li>Disabled：已禁用。</li>
     */
    public $Status;

    /**
     * @var WorkflowTrigger <p>工作流绑定的输入规则，当上传视频命中该规则到该对象时即触发工作流。</p>
     */
    public $Trigger;

    /**
     * @var TaskOutputStorage <p>媒体处理的文件输出存储位置。</p>
     */
    public $OutputStorage;

    /**
     * @var MediaProcessTaskInput <p>媒体处理类型任务参数。</p>
     */
    public $MediaProcessTask;

    /**
     * @var AiContentReviewTaskInput <p>视频内容审核类型任务参数。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AiContentReviewTask;

    /**
     * @var AiAnalysisTaskInput <p>视频内容分析类型任务参数。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AiAnalysisTask;

    /**
     * @var AiRecognitionTaskInput <p>视频内容识别类型任务参数。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AiRecognitionTask;

    /**
     * @var TaskNotifyConfig <p>任务的事件通知信息，不填代表不获取事件通知。</p>
     */
    public $TaskNotifyConfig;

    /**
     * @var integer <p>任务流的优先级，数值越大优先级越高，取值范围是 -10 到 10，不填代表 0。</p>
     */
    public $TaskPriority;

    /**
     * @var string <p>媒体处理生成的文件输出的目标目录，如<code>/movie/201907/</code>。</p>
     */
    public $OutputDir;

    /**
     * @var string <p>工作流创建时间，使用 <a href="https://cloud.tencent.com/document/product/862/37710#52">ISO 日期格式</a>。</p>
     */
    public $CreateTime;

    /**
     * @var string <p>工作流最后修改时间，使用 <a href="https://cloud.tencent.com/document/product/862/37710#52">ISO 日期格式</a>。</p>
     */
    public $UpdateTime;

    /**
     * @param integer $WorkflowId <p>工作流 ID。</p>
     * @param string $WorkflowName <p>工作流名称。</p>
     * @param string $Status <p>工作流状态，取值范围：</p><li>Enabled：已启用，</li><li>Disabled：已禁用。</li>
     * @param WorkflowTrigger $Trigger <p>工作流绑定的输入规则，当上传视频命中该规则到该对象时即触发工作流。</p>
     * @param TaskOutputStorage $OutputStorage <p>媒体处理的文件输出存储位置。</p>
     * @param MediaProcessTaskInput $MediaProcessTask <p>媒体处理类型任务参数。</p>
     * @param AiContentReviewTaskInput $AiContentReviewTask <p>视频内容审核类型任务参数。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param AiAnalysisTaskInput $AiAnalysisTask <p>视频内容分析类型任务参数。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param AiRecognitionTaskInput $AiRecognitionTask <p>视频内容识别类型任务参数。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param TaskNotifyConfig $TaskNotifyConfig <p>任务的事件通知信息，不填代表不获取事件通知。</p>
     * @param integer $TaskPriority <p>任务流的优先级，数值越大优先级越高，取值范围是 -10 到 10，不填代表 0。</p>
     * @param string $OutputDir <p>媒体处理生成的文件输出的目标目录，如<code>/movie/201907/</code>。</p>
     * @param string $CreateTime <p>工作流创建时间，使用 <a href="https://cloud.tencent.com/document/product/862/37710#52">ISO 日期格式</a>。</p>
     * @param string $UpdateTime <p>工作流最后修改时间，使用 <a href="https://cloud.tencent.com/document/product/862/37710#52">ISO 日期格式</a>。</p>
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

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Trigger",$param) and $param["Trigger"] !== null) {
            $this->Trigger = new WorkflowTrigger();
            $this->Trigger->deserialize($param["Trigger"]);
        }

        if (array_key_exists("OutputStorage",$param) and $param["OutputStorage"] !== null) {
            $this->OutputStorage = new TaskOutputStorage();
            $this->OutputStorage->deserialize($param["OutputStorage"]);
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

        if (array_key_exists("TaskNotifyConfig",$param) and $param["TaskNotifyConfig"] !== null) {
            $this->TaskNotifyConfig = new TaskNotifyConfig();
            $this->TaskNotifyConfig->deserialize($param["TaskNotifyConfig"]);
        }

        if (array_key_exists("TaskPriority",$param) and $param["TaskPriority"] !== null) {
            $this->TaskPriority = $param["TaskPriority"];
        }

        if (array_key_exists("OutputDir",$param) and $param["OutputDir"] !== null) {
            $this->OutputDir = $param["OutputDir"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }
    }
}
