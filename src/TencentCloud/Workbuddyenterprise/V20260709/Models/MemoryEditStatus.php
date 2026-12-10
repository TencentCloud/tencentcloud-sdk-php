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
namespace TencentCloud\Workbuddyenterprise\V20260709\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 一次对话修改的状态
 *
 * @method string getStatus() 获取<p>对话修改状态：QUEUED（排队）/ RUNNING（处理中）/ SUCCEEDED（完成）/ NO_CHANGE（无需修改，合法结果而非失败）/ FAILED（失败）/ NEEDS_REVIEW（待核对）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStatus(string $Status) 设置<p>对话修改状态：QUEUED（排队）/ RUNNING（处理中）/ SUCCEEDED（完成）/ NO_CHANGE（无需修改，合法结果而非失败）/ FAILED（失败）/ NEEDS_REVIEW（待核对）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getFailureReason() 获取<p>失败原因，仅 FAILED / NEEDS_REVIEW 返回：DREAM_UNAVAILABLE / RATE_LIMITED / TASK_FAILED / RECEIPT_EXPIRED / SUBMIT_INTERRUPTED</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFailureReason(string $FailureReason) 设置<p>失败原因，仅 FAILED / NEEDS_REVIEW 返回：DREAM_UNAVAILABLE / RATE_LIMITED / TASK_FAILED / RECEIPT_EXPIRED / SUBMIT_INTERRUPTED</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getEntriesWritten() 获取<p>写入的条目数，仅 SUCCEEDED / NO_CHANGE 返回；0 是合法值（字段缺失与 0 含义不同）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEntriesWritten(integer $EntriesWritten) 设置<p>写入的条目数，仅 SUCCEEDED / NO_CHANGE 返回；0 是合法值（字段缺失与 0 含义不同）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getInstructionDigest() 获取<p>指令的前 100 个字符</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setInstructionDigest(string $InstructionDigest) 设置<p>指令的前 100 个字符</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method MemberRef getOperator() 获取<p>操作人</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOperator(MemberRef $Operator) 设置<p>操作人</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCreatedTime() 获取<p>创建时间（RFC3339，UTC）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCreatedTime(string $CreatedTime) 设置<p>创建时间（RFC3339，UTC）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getFinishedTime() 获取<p>结束时间（RFC3339，UTC），未结束不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFinishedTime(string $FinishedTime) 设置<p>结束时间（RFC3339，UTC），未结束不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class MemoryEditStatus extends AbstractModel
{
    /**
     * @var string <p>对话修改状态：QUEUED（排队）/ RUNNING（处理中）/ SUCCEEDED（完成）/ NO_CHANGE（无需修改，合法结果而非失败）/ FAILED（失败）/ NEEDS_REVIEW（待核对）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Status;

    /**
     * @var string <p>失败原因，仅 FAILED / NEEDS_REVIEW 返回：DREAM_UNAVAILABLE / RATE_LIMITED / TASK_FAILED / RECEIPT_EXPIRED / SUBMIT_INTERRUPTED</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FailureReason;

    /**
     * @var integer <p>写入的条目数，仅 SUCCEEDED / NO_CHANGE 返回；0 是合法值（字段缺失与 0 含义不同）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EntriesWritten;

    /**
     * @var string <p>指令的前 100 个字符</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $InstructionDigest;

    /**
     * @var MemberRef <p>操作人</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Operator;

    /**
     * @var string <p>创建时间（RFC3339，UTC）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CreatedTime;

    /**
     * @var string <p>结束时间（RFC3339，UTC），未结束不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FinishedTime;

    /**
     * @param string $Status <p>对话修改状态：QUEUED（排队）/ RUNNING（处理中）/ SUCCEEDED（完成）/ NO_CHANGE（无需修改，合法结果而非失败）/ FAILED（失败）/ NEEDS_REVIEW（待核对）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $FailureReason <p>失败原因，仅 FAILED / NEEDS_REVIEW 返回：DREAM_UNAVAILABLE / RATE_LIMITED / TASK_FAILED / RECEIPT_EXPIRED / SUBMIT_INTERRUPTED</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $EntriesWritten <p>写入的条目数，仅 SUCCEEDED / NO_CHANGE 返回；0 是合法值（字段缺失与 0 含义不同）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $InstructionDigest <p>指令的前 100 个字符</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param MemberRef $Operator <p>操作人</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CreatedTime <p>创建时间（RFC3339，UTC）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $FinishedTime <p>结束时间（RFC3339，UTC），未结束不返回</p>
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
        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("FailureReason",$param) and $param["FailureReason"] !== null) {
            $this->FailureReason = $param["FailureReason"];
        }

        if (array_key_exists("EntriesWritten",$param) and $param["EntriesWritten"] !== null) {
            $this->EntriesWritten = $param["EntriesWritten"];
        }

        if (array_key_exists("InstructionDigest",$param) and $param["InstructionDigest"] !== null) {
            $this->InstructionDigest = $param["InstructionDigest"];
        }

        if (array_key_exists("Operator",$param) and $param["Operator"] !== null) {
            $this->Operator = new MemberRef();
            $this->Operator->deserialize($param["Operator"]);
        }

        if (array_key_exists("CreatedTime",$param) and $param["CreatedTime"] !== null) {
            $this->CreatedTime = $param["CreatedTime"];
        }

        if (array_key_exists("FinishedTime",$param) and $param["FinishedTime"] !== null) {
            $this->FinishedTime = $param["FinishedTime"];
        }
    }
}
