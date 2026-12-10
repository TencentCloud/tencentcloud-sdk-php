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
 * DescribeAgentMemoryEvolutionList请求参数结构体
 *
 * @method string getAgentId() 获取Agent 业务 ID
 * @method void setAgentId(string $AgentId) 设置Agent 业务 ID
 * @method string getVersionId() 获取Agent 版本 ID（十进制字符串，与 DescribeAgentVersionList 返回的一致）。必须属于该 Agent；记忆按版本隔离
 * @method void setVersionId(string $VersionId) 设置Agent 版本 ID（十进制字符串，与 DescribeAgentVersionList 返回的一致）。必须属于该 Agent；记忆按版本隔离
 * @method string getStatus() 获取按整体状态过滤：GENERATING / PENDING_REVIEW / SUBMITTING / SUCCEEDED / REJECTED / FAILED / EXPIRED；不传不过滤
 * @method void setStatus(string $Status) 设置按整体状态过滤：GENERATING / PENDING_REVIEW / SUBMITTING / SUCCEEDED / REJECTED / FAILED / EXPIRED；不传不过滤
 * @method integer getOffset() 获取偏移量，从 0 开始，缺省 0
 * @method void setOffset(integer $Offset) 设置偏移量，从 0 开始，缺省 0
 * @method integer getLimit() 获取返回数量，缺省 20，最大 100
 * @method void setLimit(integer $Limit) 设置返回数量，缺省 20，最大 100
 */
class DescribeAgentMemoryEvolutionListRequest extends AbstractModel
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
     * @var string 按整体状态过滤：GENERATING / PENDING_REVIEW / SUBMITTING / SUCCEEDED / REJECTED / FAILED / EXPIRED；不传不过滤
     */
    public $Status;

    /**
     * @var integer 偏移量，从 0 开始，缺省 0
     */
    public $Offset;

    /**
     * @var integer 返回数量，缺省 20，最大 100
     */
    public $Limit;

    /**
     * @param string $AgentId Agent 业务 ID
     * @param string $VersionId Agent 版本 ID（十进制字符串，与 DescribeAgentVersionList 返回的一致）。必须属于该 Agent；记忆按版本隔离
     * @param string $Status 按整体状态过滤：GENERATING / PENDING_REVIEW / SUBMITTING / SUCCEEDED / REJECTED / FAILED / EXPIRED；不传不过滤
     * @param integer $Offset 偏移量，从 0 开始，缺省 0
     * @param integer $Limit 返回数量，缺省 20，最大 100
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

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
