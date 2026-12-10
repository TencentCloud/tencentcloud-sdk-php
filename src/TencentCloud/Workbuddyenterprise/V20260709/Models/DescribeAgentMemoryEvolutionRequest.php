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
 * DescribeAgentMemoryEvolution请求参数结构体
 *
 * @method string getAgentId() 获取<p>Agent 业务 ID</p>
 * @method void setAgentId(string $AgentId) 设置<p>Agent 业务 ID</p>
 * @method string getVersionId() 获取<p>Agent 版本 ID（十进制字符串，与 DescribeAgentVersionList 返回的一致）。必须属于该 Agent；记忆按版本隔离</p>
 * @method void setVersionId(string $VersionId) 设置<p>Agent 版本 ID（十进制字符串，与 DescribeAgentVersionList 返回的一致）。必须属于该 Agent；记忆按版本隔离</p>
 * @method string getEvolutionId() 获取<p>进化记录 ID（DescribeAgentMemoryEvolutionList / DescribeMemoryEvolutionReviewList 返回）</p>
 * @method void setEvolutionId(string $EvolutionId) 设置<p>进化记录 ID（DescribeAgentMemoryEvolutionList / DescribeMemoryEvolutionReviewList 返回）</p>
 * @method integer getOffset() 获取<p>偏移量，从 0 开始，缺省 0</p>
 * @method void setOffset(integer $Offset) 设置<p>偏移量，从 0 开始，缺省 0</p>
 * @method integer getLimit() 获取<p>返回数量，缺省 20，最大 100</p>
 * @method void setLimit(integer $Limit) 设置<p>返回数量，缺省 20，最大 100</p>
 */
class DescribeAgentMemoryEvolutionRequest extends AbstractModel
{
    /**
     * @var string <p>Agent 业务 ID</p>
     */
    public $AgentId;

    /**
     * @var string <p>Agent 版本 ID（十进制字符串，与 DescribeAgentVersionList 返回的一致）。必须属于该 Agent；记忆按版本隔离</p>
     */
    public $VersionId;

    /**
     * @var string <p>进化记录 ID（DescribeAgentMemoryEvolutionList / DescribeMemoryEvolutionReviewList 返回）</p>
     */
    public $EvolutionId;

    /**
     * @var integer <p>偏移量，从 0 开始，缺省 0</p>
     */
    public $Offset;

    /**
     * @var integer <p>返回数量，缺省 20，最大 100</p>
     */
    public $Limit;

    /**
     * @param string $AgentId <p>Agent 业务 ID</p>
     * @param string $VersionId <p>Agent 版本 ID（十进制字符串，与 DescribeAgentVersionList 返回的一致）。必须属于该 Agent；记忆按版本隔离</p>
     * @param string $EvolutionId <p>进化记录 ID（DescribeAgentMemoryEvolutionList / DescribeMemoryEvolutionReviewList 返回）</p>
     * @param integer $Offset <p>偏移量，从 0 开始，缺省 0</p>
     * @param integer $Limit <p>返回数量，缺省 20，最大 100</p>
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

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
