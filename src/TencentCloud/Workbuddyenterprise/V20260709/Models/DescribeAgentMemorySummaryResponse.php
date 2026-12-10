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
 * DescribeAgentMemorySummary返回参数结构体
 *
 * @method string getAgentId() 获取回显
 * @method void setAgentId(string $AgentId) 设置回显
 * @method string getVersionId() 获取回显
 * @method void setVersionId(string $VersionId) 设置回显
 * @method boolean getMemoryEnabled() 获取Agent 当前的记忆开关。关闭时已有概览照常返回
 * @method void setMemoryEnabled(boolean $MemoryEnabled) 设置Agent 当前的记忆开关。关闭时已有概览照常返回
 * @method MemoryScopeSummary getAgentMemory() 获取该版本的共享记忆（Agent 级）。仅创建人与管理员可见
 * @method void setAgentMemory(MemoryScopeSummary $AgentMemory) 设置该版本的共享记忆（Agent 级）。仅创建人与管理员可见
 * @method MemoryScopeSummary getUserMemory() 获取调用者本人的个人记忆，Visible 恒为 true
 * @method void setUserMemory(MemoryScopeSummary $UserMemory) 设置调用者本人的个人记忆，Visible 恒为 true
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeAgentMemorySummaryResponse extends AbstractModel
{
    /**
     * @var string 回显
     */
    public $AgentId;

    /**
     * @var string 回显
     */
    public $VersionId;

    /**
     * @var boolean Agent 当前的记忆开关。关闭时已有概览照常返回
     */
    public $MemoryEnabled;

    /**
     * @var MemoryScopeSummary 该版本的共享记忆（Agent 级）。仅创建人与管理员可见
     */
    public $AgentMemory;

    /**
     * @var MemoryScopeSummary 调用者本人的个人记忆，Visible 恒为 true
     */
    public $UserMemory;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $AgentId 回显
     * @param string $VersionId 回显
     * @param boolean $MemoryEnabled Agent 当前的记忆开关。关闭时已有概览照常返回
     * @param MemoryScopeSummary $AgentMemory 该版本的共享记忆（Agent 级）。仅创建人与管理员可见
     * @param MemoryScopeSummary $UserMemory 调用者本人的个人记忆，Visible 恒为 true
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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

        if (array_key_exists("MemoryEnabled",$param) and $param["MemoryEnabled"] !== null) {
            $this->MemoryEnabled = $param["MemoryEnabled"];
        }

        if (array_key_exists("AgentMemory",$param) and $param["AgentMemory"] !== null) {
            $this->AgentMemory = new MemoryScopeSummary();
            $this->AgentMemory->deserialize($param["AgentMemory"]);
        }

        if (array_key_exists("UserMemory",$param) and $param["UserMemory"] !== null) {
            $this->UserMemory = new MemoryScopeSummary();
            $this->UserMemory->deserialize($param["UserMemory"]);
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
