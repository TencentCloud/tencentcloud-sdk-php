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
 * ModifyAgentMemoryEvolutionChange请求参数结构体
 *
 * @method string getAgentId() 获取Agent 业务 ID
 * @method void setAgentId(string $AgentId) 设置Agent 业务 ID
 * @method string getVersionId() 获取Agent 版本 ID（十进制字符串，与 DescribeAgentVersionList 返回的一致）。必须属于该 Agent；记忆按版本隔离
 * @method void setVersionId(string $VersionId) 设置Agent 版本 ID（十进制字符串，与 DescribeAgentVersionList 返回的一致）。必须属于该 Agent；记忆按版本隔离
 * @method string getEvolutionId() 获取进化记录 ID（DescribeAgentMemoryEvolutionList / DescribeMemoryEvolutionReviewList 返回）
 * @method void setEvolutionId(string $EvolutionId) 设置进化记录 ID（DescribeAgentMemoryEvolutionList / DescribeMemoryEvolutionReviewList 返回）
 * @method string getChangeId() 获取变更 ID（DescribeAgentMemoryEvolution 返回的 ChangeSet[].ChangeId）
 * @method void setChangeId(string $ChangeId) 设置变更 ID（DescribeAgentMemoryEvolution 返回的 ChangeSet[].ChangeId）
 * @method string getTitle() 获取新标题；未传不改；去除首尾空白后不能为空，最长 200 个字符
 * @method void setTitle(string $Title) 设置新标题；未传不改；去除首尾空白后不能为空，最长 200 个字符
 * @method string getBody() 获取新正文；未传不改；不能为空，最长 10000 个字符
 * @method void setBody(string $Body) 设置新正文；未传不改；不能为空，最长 10000 个字符
 * @method boolean getRejected() 获取true 驳回本条（本轮不发布）；false 取消驳回；未传不改
 * @method void setRejected(boolean $Rejected) 设置true 驳回本条（本轮不发布）；false 取消驳回；未传不改
 * @method string getRejectReason() 获取驳回原因，只在 Rejected=true 时使用，最长 512 个字符（超出截断）
 * @method void setRejectReason(string $RejectReason) 设置驳回原因，只在 Rejected=true 时使用，最长 512 个字符（超出截断）
 * @method array getConflictDecisionSet() 获取给本条变更下的冲突组选边；同一冲突组不能重复
 * @method void setConflictDecisionSet(array $ConflictDecisionSet) 设置给本条变更下的冲突组选边；同一冲突组不能重复
 */
class ModifyAgentMemoryEvolutionChangeRequest extends AbstractModel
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
     * @var string 变更 ID（DescribeAgentMemoryEvolution 返回的 ChangeSet[].ChangeId）
     */
    public $ChangeId;

    /**
     * @var string 新标题；未传不改；去除首尾空白后不能为空，最长 200 个字符
     */
    public $Title;

    /**
     * @var string 新正文；未传不改；不能为空，最长 10000 个字符
     */
    public $Body;

    /**
     * @var boolean true 驳回本条（本轮不发布）；false 取消驳回；未传不改
     */
    public $Rejected;

    /**
     * @var string 驳回原因，只在 Rejected=true 时使用，最长 512 个字符（超出截断）
     */
    public $RejectReason;

    /**
     * @var array 给本条变更下的冲突组选边；同一冲突组不能重复
     */
    public $ConflictDecisionSet;

    /**
     * @param string $AgentId Agent 业务 ID
     * @param string $VersionId Agent 版本 ID（十进制字符串，与 DescribeAgentVersionList 返回的一致）。必须属于该 Agent；记忆按版本隔离
     * @param string $EvolutionId 进化记录 ID（DescribeAgentMemoryEvolutionList / DescribeMemoryEvolutionReviewList 返回）
     * @param string $ChangeId 变更 ID（DescribeAgentMemoryEvolution 返回的 ChangeSet[].ChangeId）
     * @param string $Title 新标题；未传不改；去除首尾空白后不能为空，最长 200 个字符
     * @param string $Body 新正文；未传不改；不能为空，最长 10000 个字符
     * @param boolean $Rejected true 驳回本条（本轮不发布）；false 取消驳回；未传不改
     * @param string $RejectReason 驳回原因，只在 Rejected=true 时使用，最长 512 个字符（超出截断）
     * @param array $ConflictDecisionSet 给本条变更下的冲突组选边；同一冲突组不能重复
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

        if (array_key_exists("ChangeId",$param) and $param["ChangeId"] !== null) {
            $this->ChangeId = $param["ChangeId"];
        }

        if (array_key_exists("Title",$param) and $param["Title"] !== null) {
            $this->Title = $param["Title"];
        }

        if (array_key_exists("Body",$param) and $param["Body"] !== null) {
            $this->Body = $param["Body"];
        }

        if (array_key_exists("Rejected",$param) and $param["Rejected"] !== null) {
            $this->Rejected = $param["Rejected"];
        }

        if (array_key_exists("RejectReason",$param) and $param["RejectReason"] !== null) {
            $this->RejectReason = $param["RejectReason"];
        }

        if (array_key_exists("ConflictDecisionSet",$param) and $param["ConflictDecisionSet"] !== null) {
            $this->ConflictDecisionSet = [];
            foreach ($param["ConflictDecisionSet"] as $key => $value){
                $obj = new MemoryConflictDecision();
                $obj->deserialize($value);
                array_push($this->ConflictDecisionSet, $obj);
            }
        }
    }
}
