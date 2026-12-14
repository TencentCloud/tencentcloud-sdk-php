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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeAIAgentOverview返回参数结构体
 *
 * @method array getAIAgentStat() 获取<p>AI Agent 资产统计列表（按主机资产 AgentName 分组）</p>
 * @method void setAIAgentStat(array $AIAgentStat) 设置<p>AI Agent 资产统计列表（按主机资产 AgentName 分组）</p>
 * @method array getSandboxStat() 获取<p>沙箱模块统计列表（ACL/DLP/LLM_AUDIT），含规则开启数、主机生效覆盖、未处理告警与今日新增告警</p>
 * @method void setSandboxStat(array $SandboxStat) 设置<p>沙箱模块统计列表（ACL/DLP/LLM_AUDIT），含规则开启数、主机生效覆盖、未处理告警与今日新增告警</p>
 * @method SkillScanStat getSkillScanStat() 获取<p>技能扫描统计</p>
 * @method void setSkillScanStat(SkillScanStat $SkillScanStat) 设置<p>技能扫描统计</p>
 * @method CredStat getCredStat() 获取<p>资产凭据统计（按凭据指纹去重的凭据组数）</p>
 * @method void setCredStat(CredStat $CredStat) 设置<p>资产凭据统计（按凭据指纹去重的凭据组数）</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeAIAgentOverviewResponse extends AbstractModel
{
    /**
     * @var array <p>AI Agent 资产统计列表（按主机资产 AgentName 分组）</p>
     */
    public $AIAgentStat;

    /**
     * @var array <p>沙箱模块统计列表（ACL/DLP/LLM_AUDIT），含规则开启数、主机生效覆盖、未处理告警与今日新增告警</p>
     */
    public $SandboxStat;

    /**
     * @var SkillScanStat <p>技能扫描统计</p>
     */
    public $SkillScanStat;

    /**
     * @var CredStat <p>资产凭据统计（按凭据指纹去重的凭据组数）</p>
     */
    public $CredStat;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $AIAgentStat <p>AI Agent 资产统计列表（按主机资产 AgentName 分组）</p>
     * @param array $SandboxStat <p>沙箱模块统计列表（ACL/DLP/LLM_AUDIT），含规则开启数、主机生效覆盖、未处理告警与今日新增告警</p>
     * @param SkillScanStat $SkillScanStat <p>技能扫描统计</p>
     * @param CredStat $CredStat <p>资产凭据统计（按凭据指纹去重的凭据组数）</p>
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
        if (array_key_exists("AIAgentStat",$param) and $param["AIAgentStat"] !== null) {
            $this->AIAgentStat = [];
            foreach ($param["AIAgentStat"] as $key => $value){
                $obj = new AIAgentStat();
                $obj->deserialize($value);
                array_push($this->AIAgentStat, $obj);
            }
        }

        if (array_key_exists("SandboxStat",$param) and $param["SandboxStat"] !== null) {
            $this->SandboxStat = [];
            foreach ($param["SandboxStat"] as $key => $value){
                $obj = new SandboxStat();
                $obj->deserialize($value);
                array_push($this->SandboxStat, $obj);
            }
        }

        if (array_key_exists("SkillScanStat",$param) and $param["SkillScanStat"] !== null) {
            $this->SkillScanStat = new SkillScanStat();
            $this->SkillScanStat->deserialize($param["SkillScanStat"]);
        }

        if (array_key_exists("CredStat",$param) and $param["CredStat"] !== null) {
            $this->CredStat = new CredStat();
            $this->CredStat->deserialize($param["CredStat"]);
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
