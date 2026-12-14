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
 * AI Agent 主机信息
 *
 * @method string getUUID() 获取<p>主机 UUID</p>
 * @method void setUUID(string $UUID) 设置<p>主机 UUID</p>
 * @method string getInstanceID() 获取<p>实例 ID</p>
 * @method void setInstanceID(string $InstanceID) 设置<p>实例 ID</p>
 * @method string getInstanceName() 获取<p>实例名称</p>
 * @method void setInstanceName(string $InstanceName) 设置<p>实例名称</p>
 * @method array getAgentList() 获取<p>该主机上的 AI Agent 列表</p>
 * @method void setAgentList(array $AgentList) 设置<p>该主机上的 AI Agent 列表</p>
 * @method array getMetadataRiskList() 获取<p>主机元数据风险列表，主机上任一 Agent 命中即计入</p><p>枚举值：</p><ul><li>AK_TMP：元数据可获取临时密钥</li><li>USER_DATA：元数据可获取用户数据</li></ul>
 * @method void setMetadataRiskList(array $MetadataRiskList) 设置<p>主机元数据风险列表，主机上任一 Agent 命中即计入</p><p>枚举值：</p><ul><li>AK_TMP：元数据可获取临时密钥</li><li>USER_DATA：元数据可获取用户数据</li></ul>
 * @method string getIdentityTimeFirst() 获取<p>首次识别时间</p>
 * @method void setIdentityTimeFirst(string $IdentityTimeFirst) 设置<p>首次识别时间</p>
 * @method string getIdentityTimeLast() 获取<p>最近识别时间</p>
 * @method void setIdentityTimeLast(string $IdentityTimeLast) 设置<p>最近识别时间</p>
 * @method string getIdentityMethod() 获取<p>资产识别方式</p><p>枚举值：</p><ul><li>ASSET：资产识别</li><li>NETWORK：网络识别</li></ul>
 * @method void setIdentityMethod(string $IdentityMethod) 设置<p>资产识别方式</p><p>枚举值：</p><ul><li>ASSET：资产识别</li><li>NETWORK：网络识别</li></ul>
 * @method AIAgentHostSandbox getSandboxStat() 获取<p>该主机的沙箱信息：流量/命令沙箱插件状态与各模块统计</p>
 * @method void setSandboxStat(AIAgentHostSandbox $SandboxStat) 设置<p>该主机的沙箱信息：流量/命令沙箱插件状态与各模块统计</p>
 * @method SkillHostStat getSkillStat() 获取<p>该主机的技能扫描统计</p>
 * @method void setSkillStat(SkillHostStat $SkillStat) 设置<p>该主机的技能扫描统计</p>
 * @method string getPayStatus() 获取<p>主机付费版本</p><p>枚举值：</p><ul><li>空（付费版本不可知：云主机信息缺失）</li><li>BASIC：基础版</li><li>PRO：专业版</li><li>ULTIMATE：旗舰版</li><li>CHEAP_PRO：普惠版</li></ul>
 * @method void setPayStatus(string $PayStatus) 设置<p>主机付费版本</p><p>枚举值：</p><ul><li>空（付费版本不可知：云主机信息缺失）</li><li>BASIC：基础版</li><li>PRO：专业版</li><li>ULTIMATE：旗舰版</li><li>CHEAP_PRO：普惠版</li></ul>
 * @method AIAgentMachineInfo getMachineInfo() 获取<p>主机基础信息，包括机器类型、IP、标签、主机唯一标识和地域</p>
 * @method void setMachineInfo(AIAgentMachineInfo $MachineInfo) 设置<p>主机基础信息，包括机器类型、IP、标签、主机唯一标识和地域</p>
 */
class AIAgentHost extends AbstractModel
{
    /**
     * @var string <p>主机 UUID</p>
     */
    public $UUID;

    /**
     * @var string <p>实例 ID</p>
     */
    public $InstanceID;

    /**
     * @var string <p>实例名称</p>
     */
    public $InstanceName;

    /**
     * @var array <p>该主机上的 AI Agent 列表</p>
     */
    public $AgentList;

    /**
     * @var array <p>主机元数据风险列表，主机上任一 Agent 命中即计入</p><p>枚举值：</p><ul><li>AK_TMP：元数据可获取临时密钥</li><li>USER_DATA：元数据可获取用户数据</li></ul>
     */
    public $MetadataRiskList;

    /**
     * @var string <p>首次识别时间</p>
     */
    public $IdentityTimeFirst;

    /**
     * @var string <p>最近识别时间</p>
     */
    public $IdentityTimeLast;

    /**
     * @var string <p>资产识别方式</p><p>枚举值：</p><ul><li>ASSET：资产识别</li><li>NETWORK：网络识别</li></ul>
     */
    public $IdentityMethod;

    /**
     * @var AIAgentHostSandbox <p>该主机的沙箱信息：流量/命令沙箱插件状态与各模块统计</p>
     */
    public $SandboxStat;

    /**
     * @var SkillHostStat <p>该主机的技能扫描统计</p>
     */
    public $SkillStat;

    /**
     * @var string <p>主机付费版本</p><p>枚举值：</p><ul><li>空（付费版本不可知：云主机信息缺失）</li><li>BASIC：基础版</li><li>PRO：专业版</li><li>ULTIMATE：旗舰版</li><li>CHEAP_PRO：普惠版</li></ul>
     */
    public $PayStatus;

    /**
     * @var AIAgentMachineInfo <p>主机基础信息，包括机器类型、IP、标签、主机唯一标识和地域</p>
     */
    public $MachineInfo;

    /**
     * @param string $UUID <p>主机 UUID</p>
     * @param string $InstanceID <p>实例 ID</p>
     * @param string $InstanceName <p>实例名称</p>
     * @param array $AgentList <p>该主机上的 AI Agent 列表</p>
     * @param array $MetadataRiskList <p>主机元数据风险列表，主机上任一 Agent 命中即计入</p><p>枚举值：</p><ul><li>AK_TMP：元数据可获取临时密钥</li><li>USER_DATA：元数据可获取用户数据</li></ul>
     * @param string $IdentityTimeFirst <p>首次识别时间</p>
     * @param string $IdentityTimeLast <p>最近识别时间</p>
     * @param string $IdentityMethod <p>资产识别方式</p><p>枚举值：</p><ul><li>ASSET：资产识别</li><li>NETWORK：网络识别</li></ul>
     * @param AIAgentHostSandbox $SandboxStat <p>该主机的沙箱信息：流量/命令沙箱插件状态与各模块统计</p>
     * @param SkillHostStat $SkillStat <p>该主机的技能扫描统计</p>
     * @param string $PayStatus <p>主机付费版本</p><p>枚举值：</p><ul><li>空（付费版本不可知：云主机信息缺失）</li><li>BASIC：基础版</li><li>PRO：专业版</li><li>ULTIMATE：旗舰版</li><li>CHEAP_PRO：普惠版</li></ul>
     * @param AIAgentMachineInfo $MachineInfo <p>主机基础信息，包括机器类型、IP、标签、主机唯一标识和地域</p>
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
        if (array_key_exists("UUID",$param) and $param["UUID"] !== null) {
            $this->UUID = $param["UUID"];
        }

        if (array_key_exists("InstanceID",$param) and $param["InstanceID"] !== null) {
            $this->InstanceID = $param["InstanceID"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("AgentList",$param) and $param["AgentList"] !== null) {
            $this->AgentList = [];
            foreach ($param["AgentList"] as $key => $value){
                $obj = new AIAgentAgentInfo();
                $obj->deserialize($value);
                array_push($this->AgentList, $obj);
            }
        }

        if (array_key_exists("MetadataRiskList",$param) and $param["MetadataRiskList"] !== null) {
            $this->MetadataRiskList = $param["MetadataRiskList"];
        }

        if (array_key_exists("IdentityTimeFirst",$param) and $param["IdentityTimeFirst"] !== null) {
            $this->IdentityTimeFirst = $param["IdentityTimeFirst"];
        }

        if (array_key_exists("IdentityTimeLast",$param) and $param["IdentityTimeLast"] !== null) {
            $this->IdentityTimeLast = $param["IdentityTimeLast"];
        }

        if (array_key_exists("IdentityMethod",$param) and $param["IdentityMethod"] !== null) {
            $this->IdentityMethod = $param["IdentityMethod"];
        }

        if (array_key_exists("SandboxStat",$param) and $param["SandboxStat"] !== null) {
            $this->SandboxStat = new AIAgentHostSandbox();
            $this->SandboxStat->deserialize($param["SandboxStat"]);
        }

        if (array_key_exists("SkillStat",$param) and $param["SkillStat"] !== null) {
            $this->SkillStat = new SkillHostStat();
            $this->SkillStat->deserialize($param["SkillStat"]);
        }

        if (array_key_exists("PayStatus",$param) and $param["PayStatus"] !== null) {
            $this->PayStatus = $param["PayStatus"];
        }

        if (array_key_exists("MachineInfo",$param) and $param["MachineInfo"] !== null) {
            $this->MachineInfo = new AIAgentMachineInfo();
            $this->MachineInfo->deserialize($param["MachineInfo"]);
        }
    }
}
