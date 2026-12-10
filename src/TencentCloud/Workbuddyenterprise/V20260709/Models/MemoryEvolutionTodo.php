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
 * 跨 Agent 待办里的一轮进化：MemoryEvolution 的字段加上所属 Agent 与版本
 *
 * @method string getEvolutionId() 获取<p>进化记录 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEvolutionId(string $EvolutionId) 设置<p>进化记录 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStatus() 获取<p>整体状态：GENERATING（生成中）/ PENDING_REVIEW（待审）/ SUBMITTING（提交中）/ SUCCEEDED（成功）/ REJECTED（已驳回）/ FAILED（失败）/ EXPIRED（已过期）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStatus(string $Status) 设置<p>整体状态：GENERATING（生成中）/ PENDING_REVIEW（待审）/ SUBMITTING（提交中）/ SUCCEEDED（成功）/ REJECTED（已驳回）/ FAILED（失败）/ EXPIRED（已过期）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getReviewStatus() 获取<p>审核状态：PENDING（待审核）/ APPROVED（已通过）/ PARTIALLY_APPROVED（部分通过）/ REJECTED（已驳回）/ INVALID（已失效）。由 Status 与审批记录派生，不适用时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setReviewStatus(string $ReviewStatus) 设置<p>审核状态：PENDING（待审核）/ APPROVED（已通过）/ PARTIALLY_APPROVED（部分通过）/ REJECTED（已驳回）/ INVALID（已失效）。由 Status 与审批记录派生，不适用时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getEffectStatus() 获取<p>生效状态：APPLYING（生效中）/ EFFECTIVE（已生效）/ PARTIALLY_EFFECTIVE（部分生效，暂无数据来源，现阶段不会出现）/ FAILED（生效失败）。不适用时不返回；调用方对未知取值需兜底</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEffectStatus(string $EffectStatus) 设置<p>生效状态：APPLYING（生效中）/ EFFECTIVE（已生效）/ PARTIALLY_EFFECTIVE（部分生效，暂无数据来源，现阶段不会出现）/ FAILED（生效失败）。不适用时不返回；调用方对未知取值需兜底</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getChangeCount() 获取<p>这一轮的变更总数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setChangeCount(integer $ChangeCount) 设置<p>这一轮的变更总数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getRejectedChangeCount() 获取<p>被单条驳回（本轮不发布）的变更数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRejectedChangeCount(integer $RejectedChangeCount) 设置<p>被单条驳回（本轮不发布）的变更数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getUnconfirmedConflictGroupCount() 获取<p>还没选边的冲突组数（被单条驳回的变更不计）。大于 0 时不能批准</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUnconfirmedConflictGroupCount(integer $UnconfirmedConflictGroupCount) 设置<p>还没选边的冲突组数（被单条驳回的变更不计）。大于 0 时不能批准</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCreatedTime() 获取<p>创建时间（RFC3339，UTC）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCreatedTime(string $CreatedTime) 设置<p>创建时间（RFC3339，UTC）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getExpiredTime() 获取<p>到期时间（RFC3339，UTC），估算值：创建时间 + 72 小时</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setExpiredTime(string $ExpiredTime) 设置<p>到期时间（RFC3339，UTC），估算值：创建时间 + 72 小时</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getAgentId() 获取<p>Agent 业务 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAgentId(string $AgentId) 设置<p>Agent 业务 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getAgentName() 获取<p>Agent 名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAgentName(string $AgentName) 设置<p>Agent 名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getVersionId() 获取<p>Agent 版本 ID（十进制字符串）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setVersionId(string $VersionId) 设置<p>Agent 版本 ID（十进制字符串）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getVersionName() 获取<p>版本名称，如 prod-3</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setVersionName(string $VersionName) 设置<p>版本名称，如 prod-3</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class MemoryEvolutionTodo extends AbstractModel
{
    /**
     * @var string <p>进化记录 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EvolutionId;

    /**
     * @var string <p>整体状态：GENERATING（生成中）/ PENDING_REVIEW（待审）/ SUBMITTING（提交中）/ SUCCEEDED（成功）/ REJECTED（已驳回）/ FAILED（失败）/ EXPIRED（已过期）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Status;

    /**
     * @var string <p>审核状态：PENDING（待审核）/ APPROVED（已通过）/ PARTIALLY_APPROVED（部分通过）/ REJECTED（已驳回）/ INVALID（已失效）。由 Status 与审批记录派生，不适用时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ReviewStatus;

    /**
     * @var string <p>生效状态：APPLYING（生效中）/ EFFECTIVE（已生效）/ PARTIALLY_EFFECTIVE（部分生效，暂无数据来源，现阶段不会出现）/ FAILED（生效失败）。不适用时不返回；调用方对未知取值需兜底</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EffectStatus;

    /**
     * @var integer <p>这一轮的变更总数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ChangeCount;

    /**
     * @var integer <p>被单条驳回（本轮不发布）的变更数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RejectedChangeCount;

    /**
     * @var integer <p>还没选边的冲突组数（被单条驳回的变更不计）。大于 0 时不能批准</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UnconfirmedConflictGroupCount;

    /**
     * @var string <p>创建时间（RFC3339，UTC）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CreatedTime;

    /**
     * @var string <p>到期时间（RFC3339，UTC），估算值：创建时间 + 72 小时</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ExpiredTime;

    /**
     * @var string <p>Agent 业务 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AgentId;

    /**
     * @var string <p>Agent 名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AgentName;

    /**
     * @var string <p>Agent 版本 ID（十进制字符串）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $VersionId;

    /**
     * @var string <p>版本名称，如 prod-3</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $VersionName;

    /**
     * @param string $EvolutionId <p>进化记录 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Status <p>整体状态：GENERATING（生成中）/ PENDING_REVIEW（待审）/ SUBMITTING（提交中）/ SUCCEEDED（成功）/ REJECTED（已驳回）/ FAILED（失败）/ EXPIRED（已过期）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ReviewStatus <p>审核状态：PENDING（待审核）/ APPROVED（已通过）/ PARTIALLY_APPROVED（部分通过）/ REJECTED（已驳回）/ INVALID（已失效）。由 Status 与审批记录派生，不适用时不返回</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $EffectStatus <p>生效状态：APPLYING（生效中）/ EFFECTIVE（已生效）/ PARTIALLY_EFFECTIVE（部分生效，暂无数据来源，现阶段不会出现）/ FAILED（生效失败）。不适用时不返回；调用方对未知取值需兜底</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $ChangeCount <p>这一轮的变更总数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $RejectedChangeCount <p>被单条驳回（本轮不发布）的变更数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $UnconfirmedConflictGroupCount <p>还没选边的冲突组数（被单条驳回的变更不计）。大于 0 时不能批准</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CreatedTime <p>创建时间（RFC3339，UTC）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ExpiredTime <p>到期时间（RFC3339，UTC），估算值：创建时间 + 72 小时</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $AgentId <p>Agent 业务 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $AgentName <p>Agent 名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $VersionId <p>Agent 版本 ID（十进制字符串）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $VersionName <p>版本名称，如 prod-3</p>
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
        if (array_key_exists("EvolutionId",$param) and $param["EvolutionId"] !== null) {
            $this->EvolutionId = $param["EvolutionId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("ReviewStatus",$param) and $param["ReviewStatus"] !== null) {
            $this->ReviewStatus = $param["ReviewStatus"];
        }

        if (array_key_exists("EffectStatus",$param) and $param["EffectStatus"] !== null) {
            $this->EffectStatus = $param["EffectStatus"];
        }

        if (array_key_exists("ChangeCount",$param) and $param["ChangeCount"] !== null) {
            $this->ChangeCount = $param["ChangeCount"];
        }

        if (array_key_exists("RejectedChangeCount",$param) and $param["RejectedChangeCount"] !== null) {
            $this->RejectedChangeCount = $param["RejectedChangeCount"];
        }

        if (array_key_exists("UnconfirmedConflictGroupCount",$param) and $param["UnconfirmedConflictGroupCount"] !== null) {
            $this->UnconfirmedConflictGroupCount = $param["UnconfirmedConflictGroupCount"];
        }

        if (array_key_exists("CreatedTime",$param) and $param["CreatedTime"] !== null) {
            $this->CreatedTime = $param["CreatedTime"];
        }

        if (array_key_exists("ExpiredTime",$param) and $param["ExpiredTime"] !== null) {
            $this->ExpiredTime = $param["ExpiredTime"];
        }

        if (array_key_exists("AgentId",$param) and $param["AgentId"] !== null) {
            $this->AgentId = $param["AgentId"];
        }

        if (array_key_exists("AgentName",$param) and $param["AgentName"] !== null) {
            $this->AgentName = $param["AgentName"];
        }

        if (array_key_exists("VersionId",$param) and $param["VersionId"] !== null) {
            $this->VersionId = $param["VersionId"];
        }

        if (array_key_exists("VersionName",$param) and $param["VersionName"] !== null) {
            $this->VersionName = $param["VersionName"];
        }
    }
}
