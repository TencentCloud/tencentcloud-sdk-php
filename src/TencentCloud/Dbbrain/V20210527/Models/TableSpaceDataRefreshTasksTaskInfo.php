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
namespace TencentCloud\Dbbrain\V20210527\Models;
use TencentCloud\Common\AbstractModel;

/**
 * TaskInfo
 *
 * @method integer getAsyncRequestId() 获取<p>AsyncRequestId（字段详细说明待补充）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAsyncRequestId(integer $AsyncRequestId) 设置<p>AsyncRequestId（字段详细说明待补充）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getInstanceId() 获取<p>InstanceId（字段详细说明待补充）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setInstanceId(string $InstanceId) 设置<p>InstanceId（字段详细说明待补充）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTaskStatus() 获取<p>TaskStatus（字段详细说明待补充）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTaskStatus(string $TaskStatus) 设置<p>TaskStatus（字段详细说明待补充）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getInternalTaskStatus() 获取<p>底层 task_item 状态，仅 mysql TableSpace 会基于该字段做 TaskStatus 兜底。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setInternalTaskStatus(string $InternalTaskStatus) 设置<p>底层 task_item 状态，仅 mysql TableSpace 会基于该字段做 TaskStatus 兜底。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getProgress() 获取<p>Progress（字段详细说明待补充）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProgress(integer $Progress) 设置<p>Progress（字段详细说明待补充）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCreateTime() 获取<p>格式：yyyy-MM-dd HH:mm:ss。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCreateTime(string $CreateTime) 设置<p>格式：yyyy-MM-dd HH:mm:ss。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStartTime() 获取<p>格式：yyyy-MM-dd HH:mm:ss。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStartTime(string $StartTime) 设置<p>格式：yyyy-MM-dd HH:mm:ss。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getEndTime() 获取<p>格式：yyyy-MM-dd HH:mm:ss。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEndTime(string $EndTime) 设置<p>格式：yyyy-MM-dd HH:mm:ss。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getItem() 获取<p>Item（字段详细说明待补充）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setItem(string $Item) 设置<p>Item（字段详细说明待补充）</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class TableSpaceDataRefreshTasksTaskInfo extends AbstractModel
{
    /**
     * @var integer <p>AsyncRequestId（字段详细说明待补充）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AsyncRequestId;

    /**
     * @var string <p>InstanceId（字段详细说明待补充）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $InstanceId;

    /**
     * @var string <p>TaskStatus（字段详细说明待补充）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TaskStatus;

    /**
     * @var string <p>底层 task_item 状态，仅 mysql TableSpace 会基于该字段做 TaskStatus 兜底。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $InternalTaskStatus;

    /**
     * @var integer <p>Progress（字段详细说明待补充）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Progress;

    /**
     * @var string <p>格式：yyyy-MM-dd HH:mm:ss。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CreateTime;

    /**
     * @var string <p>格式：yyyy-MM-dd HH:mm:ss。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $StartTime;

    /**
     * @var string <p>格式：yyyy-MM-dd HH:mm:ss。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EndTime;

    /**
     * @var string <p>Item（字段详细说明待补充）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Item;

    /**
     * @param integer $AsyncRequestId <p>AsyncRequestId（字段详细说明待补充）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $InstanceId <p>InstanceId（字段详细说明待补充）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TaskStatus <p>TaskStatus（字段详细说明待补充）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $InternalTaskStatus <p>底层 task_item 状态，仅 mysql TableSpace 会基于该字段做 TaskStatus 兜底。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Progress <p>Progress（字段详细说明待补充）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CreateTime <p>格式：yyyy-MM-dd HH:mm:ss。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $StartTime <p>格式：yyyy-MM-dd HH:mm:ss。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $EndTime <p>格式：yyyy-MM-dd HH:mm:ss。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Item <p>Item（字段详细说明待补充）</p>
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
        if (array_key_exists("AsyncRequestId",$param) and $param["AsyncRequestId"] !== null) {
            $this->AsyncRequestId = $param["AsyncRequestId"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("TaskStatus",$param) and $param["TaskStatus"] !== null) {
            $this->TaskStatus = $param["TaskStatus"];
        }

        if (array_key_exists("InternalTaskStatus",$param) and $param["InternalTaskStatus"] !== null) {
            $this->InternalTaskStatus = $param["InternalTaskStatus"];
        }

        if (array_key_exists("Progress",$param) and $param["Progress"] !== null) {
            $this->Progress = $param["Progress"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("Item",$param) and $param["Item"] !== null) {
            $this->Item = $param["Item"];
        }
    }
}
