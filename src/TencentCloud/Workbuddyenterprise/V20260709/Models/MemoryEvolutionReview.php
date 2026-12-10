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
 * 一次审批的历史记录
 *
 * @method string getReviewId() 获取审批 ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setReviewId(string $ReviewId) 设置审批 ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDecision() 获取审批决定：APPROVE / REJECT
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDecision(string $Decision) 设置审批决定：APPROVE / REJECT
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getReason() 获取审批理由
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setReason(string $Reason) 设置审批理由
注意：此字段可能返回 null，表示取不到有效值。
 * @method MemberRef getReviewer() 获取审批人
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setReviewer(MemberRef $Reviewer) 设置审批人
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getResult() 获取这次审批的最终结果：SUCCEEDED / REJECTED / FAILED / NEEDS_REVIEW；跟踪中为空串
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResult(string $Result) 设置这次审批的最终结果：SUCCEEDED / REJECTED / FAILED / NEEDS_REVIEW；跟踪中为空串
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCreatedTime() 获取审批时间（RFC3339，UTC）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCreatedTime(string $CreatedTime) 设置审批时间（RFC3339，UTC）
注意：此字段可能返回 null，表示取不到有效值。
 */
class MemoryEvolutionReview extends AbstractModel
{
    /**
     * @var string 审批 ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ReviewId;

    /**
     * @var string 审批决定：APPROVE / REJECT
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Decision;

    /**
     * @var string 审批理由
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Reason;

    /**
     * @var MemberRef 审批人
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Reviewer;

    /**
     * @var string 这次审批的最终结果：SUCCEEDED / REJECTED / FAILED / NEEDS_REVIEW；跟踪中为空串
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Result;

    /**
     * @var string 审批时间（RFC3339，UTC）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CreatedTime;

    /**
     * @param string $ReviewId 审批 ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Decision 审批决定：APPROVE / REJECT
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Reason 审批理由
注意：此字段可能返回 null，表示取不到有效值。
     * @param MemberRef $Reviewer 审批人
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Result 这次审批的最终结果：SUCCEEDED / REJECTED / FAILED / NEEDS_REVIEW；跟踪中为空串
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CreatedTime 审批时间（RFC3339，UTC）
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
        if (array_key_exists("ReviewId",$param) and $param["ReviewId"] !== null) {
            $this->ReviewId = $param["ReviewId"];
        }

        if (array_key_exists("Decision",$param) and $param["Decision"] !== null) {
            $this->Decision = $param["Decision"];
        }

        if (array_key_exists("Reason",$param) and $param["Reason"] !== null) {
            $this->Reason = $param["Reason"];
        }

        if (array_key_exists("Reviewer",$param) and $param["Reviewer"] !== null) {
            $this->Reviewer = new MemberRef();
            $this->Reviewer->deserialize($param["Reviewer"]);
        }

        if (array_key_exists("Result",$param) and $param["Result"] !== null) {
            $this->Result = $param["Result"];
        }

        if (array_key_exists("CreatedTime",$param) and $param["CreatedTime"] !== null) {
            $this->CreatedTime = $param["CreatedTime"];
        }
    }
}
