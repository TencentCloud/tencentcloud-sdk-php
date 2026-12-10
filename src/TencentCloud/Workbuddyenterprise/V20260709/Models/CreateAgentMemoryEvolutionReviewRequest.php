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
 * CreateAgentMemoryEvolutionReview请求参数结构体
 *
 * @method string getAgentId() 获取Agent 业务 ID
 * @method void setAgentId(string $AgentId) 设置Agent 业务 ID
 * @method string getVersionId() 获取Agent 版本 ID（十进制字符串，与 DescribeAgentVersionList 返回的一致）。必须属于该 Agent；记忆按版本隔离
 * @method void setVersionId(string $VersionId) 设置Agent 版本 ID（十进制字符串，与 DescribeAgentVersionList 返回的一致）。必须属于该 Agent；记忆按版本隔离
 * @method string getEvolutionId() 获取进化记录 ID（DescribeAgentMemoryEvolutionList / DescribeMemoryEvolutionReviewList 返回）
 * @method void setEvolutionId(string $EvolutionId) 设置进化记录 ID（DescribeAgentMemoryEvolutionList / DescribeMemoryEvolutionReviewList 返回）
 * @method string getDecision() 获取审批决定：APPROVE（发布所有未驳回的变更）/ REJECT（整轮驳回）
 * @method void setDecision(string $Decision) 设置审批决定：APPROVE（发布所有未驳回的变更）/ REJECT（整轮驳回）
 * @method string getReason() 获取审批理由，最长 512 个字符，可空
 * @method void setReason(string $Reason) 设置审批理由，最长 512 个字符，可空
 * @method string getClientToken() 获取防重复点击令牌，最长 64 个字符。同一轮同一令牌只产生一次审批，之后返回首次的结果（可能已是终态）。可空
 * @method void setClientToken(string $ClientToken) 设置防重复点击令牌，最长 64 个字符。同一轮同一令牌只产生一次审批，之后返回首次的结果（可能已是终态）。可空
 */
class CreateAgentMemoryEvolutionReviewRequest extends AbstractModel
{
    /**
     * @var string Agent 业务 ID
     */
    public $AgentId;

    /**
     * @var string Agent 版本 ID（十进制字符串，与 DescribeAgentVersionList 返回的一致）。必须属于该 Agent；记忆按版本隔离
     */
    public $VersionId;

    /**
     * @var string 进化记录 ID（DescribeAgentMemoryEvolutionList / DescribeMemoryEvolutionReviewList 返回）
     */
    public $EvolutionId;

    /**
     * @var string 审批决定：APPROVE（发布所有未驳回的变更）/ REJECT（整轮驳回）
     */
    public $Decision;

    /**
     * @var string 审批理由，最长 512 个字符，可空
     */
    public $Reason;

    /**
     * @var string 防重复点击令牌，最长 64 个字符。同一轮同一令牌只产生一次审批，之后返回首次的结果（可能已是终态）。可空
     */
    public $ClientToken;

    /**
     * @param string $AgentId Agent 业务 ID
     * @param string $VersionId Agent 版本 ID（十进制字符串，与 DescribeAgentVersionList 返回的一致）。必须属于该 Agent；记忆按版本隔离
     * @param string $EvolutionId 进化记录 ID（DescribeAgentMemoryEvolutionList / DescribeMemoryEvolutionReviewList 返回）
     * @param string $Decision 审批决定：APPROVE（发布所有未驳回的变更）/ REJECT（整轮驳回）
     * @param string $Reason 审批理由，最长 512 个字符，可空
     * @param string $ClientToken 防重复点击令牌，最长 64 个字符。同一轮同一令牌只产生一次审批，之后返回首次的结果（可能已是终态）。可空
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
        if (array_key_exists("AgentId",$param) and $param["AgentId"] !== null) {
            $this->AgentId = $param["AgentId"];
        }

        if (array_key_exists("VersionId",$param) and $param["VersionId"] !== null) {
            $this->VersionId = $param["VersionId"];
        }

        if (array_key_exists("EvolutionId",$param) and $param["EvolutionId"] !== null) {
            $this->EvolutionId = $param["EvolutionId"];
        }

        if (array_key_exists("Decision",$param) and $param["Decision"] !== null) {
            $this->Decision = $param["Decision"];
        }

        if (array_key_exists("Reason",$param) and $param["Reason"] !== null) {
            $this->Reason = $param["Reason"];
        }

        if (array_key_exists("ClientToken",$param) and $param["ClientToken"] !== null) {
            $this->ClientToken = $param["ClientToken"];
        }
    }
}
