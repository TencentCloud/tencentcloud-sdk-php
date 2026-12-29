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
 * 开发机单次运行记录
 *
 * @method string getInstanceId() 获取<p>执行ID (Job 实例ID)</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>执行ID (Job 实例ID)</p>
 * @method string getStartTime() 获取<p>运行开始时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStartTime(string $StartTime) 设置<p>运行开始时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getEndTime() 获取<p>结束时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEndTime(string $EndTime) 设置<p>结束时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStopReason() 获取<p>停止原因</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStopReason(string $StopReason) 设置<p>停止原因</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStatus() 获取<p>Job 状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStatus(string $Status) 设置<p>Job 状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class NotebookRunRecord extends AbstractModel
{
    /**
     * @var string <p>执行ID (Job 实例ID)</p>
     */
    public $InstanceId;

    /**
     * @var string <p>运行开始时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $StartTime;

    /**
     * @var string <p>结束时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EndTime;

    /**
     * @var string <p>停止原因</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $StopReason;

    /**
     * @var string <p>Job 状态</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Status;

    /**
     * @param string $InstanceId <p>执行ID (Job 实例ID)</p>
     * @param string $StartTime <p>运行开始时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $EndTime <p>结束时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $StopReason <p>停止原因</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Status <p>Job 状态</p>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("StopReason",$param) and $param["StopReason"] !== null) {
            $this->StopReason = $param["StopReason"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }
    }
}
