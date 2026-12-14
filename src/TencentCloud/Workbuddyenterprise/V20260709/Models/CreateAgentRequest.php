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
 * CreateAgent请求参数结构体
 *
 * @method string getAgentName() 获取<p>Agent 名称</p>
 * @method void setAgentName(string $AgentName) 设置<p>Agent 名称</p>
 * @method string getDescription() 获取<p>Agent 描述</p>
 * @method void setDescription(string $Description) 设置<p>Agent 描述</p>
 * @method string getAvatarUrl() 获取<p>头像 URL</p>
 * @method void setAvatarUrl(string $AvatarUrl) 设置<p>头像 URL</p>
 * @method string getModel() 获取<p>模型标识</p>
 * @method void setModel(string $Model) 设置<p>模型标识</p>
 * @method string getManifest() 获取<p>Manifest v2.0 原文（JSON 字符串），作为 default 版本初始内容。ConnectorSet 非空时 Manifest 不可为空，否则返回 InvalidParameter</p>
 * @method void setManifest(string $Manifest) 设置<p>Manifest v2.0 原文（JSON 字符串），作为 default 版本初始内容。ConnectorSet 非空时 Manifest 不可为空，否则返回 InvalidParameter</p>
 * @method array getConnectorSet() 获取<p>该 Agent 最终绑定的连接器集合（全量覆盖语义）：缺省 = 不绑定连接器；非空 = 物化为 manifest v2 mcp_servers 网关条目。ConnectorSet 非空时 Manifest 不可为空，否则返回 InvalidParameter</p>
 * @method void setConnectorSet(array $ConnectorSet) 设置<p>该 Agent 最终绑定的连接器集合（全量覆盖语义）：缺省 = 不绑定连接器；非空 = 物化为 manifest v2 mcp_servers 网关条目。ConnectorSet 非空时 Manifest 不可为空，否则返回 InvalidParameter</p>
 * @method string getAccountId() 获取<p>绑定的 OneID 企业账号 ID。非空时必须是当前主账号已在企业授权表（t_managed_agent_enterprise_authorization）中授权的租户，否则返回 UnauthorizedOperation.AccountNotAuthorized。绑定后不可修改。TrimSpace 后长度 1~64 字符</p>
 * @method void setAccountId(string $AccountId) 设置<p>绑定的 OneID 企业账号 ID。非空时必须是当前主账号已在企业授权表（t_managed_agent_enterprise_authorization）中授权的租户，否则返回 UnauthorizedOperation.AccountNotAuthorized。绑定后不可修改。TrimSpace 后长度 1~64 字符</p>
 * @method boolean getMemoryEnabled() 获取<p>记忆开关</p>
 * @method void setMemoryEnabled(boolean $MemoryEnabled) 设置<p>记忆开关</p>
 * @method CapabilityIntro getCapabilityIntro() 获取<p>能力介绍（Agent 级属性，不跟版本）。结构为有序块数组 {Blocks:[...]}；缺省 / null / Blocks 为空数组 = 未配置，读侧回退 Description。最多 8 块、图片块 ≤6、视频块 ≤1、序列化后 ≤32 KB；图片/视频地址必须是 DescribeUploadCredential（Kind=PUBLIC）返回的 PublicUrl 前缀下的 http(s) 地址，否则返回 InvalidParameter.CapabilityIntro</p>
 * @method void setCapabilityIntro(CapabilityIntro $CapabilityIntro) 设置<p>能力介绍（Agent 级属性，不跟版本）。结构为有序块数组 {Blocks:[...]}；缺省 / null / Blocks 为空数组 = 未配置，读侧回退 Description。最多 8 块、图片块 ≤6、视频块 ≤1、序列化后 ≤32 KB；图片/视频地址必须是 DescribeUploadCredential（Kind=PUBLIC）返回的 PublicUrl 前缀下的 http(s) 地址，否则返回 InvalidParameter.CapabilityIntro</p>
 */
class CreateAgentRequest extends AbstractModel
{
    /**
     * @var string <p>Agent 名称</p>
     */
    public $AgentName;

    /**
     * @var string <p>Agent 描述</p>
     */
    public $Description;

    /**
     * @var string <p>头像 URL</p>
     */
    public $AvatarUrl;

    /**
     * @var string <p>模型标识</p>
     */
    public $Model;

    /**
     * @var string <p>Manifest v2.0 原文（JSON 字符串），作为 default 版本初始内容。ConnectorSet 非空时 Manifest 不可为空，否则返回 InvalidParameter</p>
     */
    public $Manifest;

    /**
     * @var array <p>该 Agent 最终绑定的连接器集合（全量覆盖语义）：缺省 = 不绑定连接器；非空 = 物化为 manifest v2 mcp_servers 网关条目。ConnectorSet 非空时 Manifest 不可为空，否则返回 InvalidParameter</p>
     */
    public $ConnectorSet;

    /**
     * @var string <p>绑定的 OneID 企业账号 ID。非空时必须是当前主账号已在企业授权表（t_managed_agent_enterprise_authorization）中授权的租户，否则返回 UnauthorizedOperation.AccountNotAuthorized。绑定后不可修改。TrimSpace 后长度 1~64 字符</p>
     */
    public $AccountId;

    /**
     * @var boolean <p>记忆开关</p>
     */
    public $MemoryEnabled;

    /**
     * @var CapabilityIntro <p>能力介绍（Agent 级属性，不跟版本）。结构为有序块数组 {Blocks:[...]}；缺省 / null / Blocks 为空数组 = 未配置，读侧回退 Description。最多 8 块、图片块 ≤6、视频块 ≤1、序列化后 ≤32 KB；图片/视频地址必须是 DescribeUploadCredential（Kind=PUBLIC）返回的 PublicUrl 前缀下的 http(s) 地址，否则返回 InvalidParameter.CapabilityIntro</p>
     */
    public $CapabilityIntro;

    /**
     * @param string $AgentName <p>Agent 名称</p>
     * @param string $Description <p>Agent 描述</p>
     * @param string $AvatarUrl <p>头像 URL</p>
     * @param string $Model <p>模型标识</p>
     * @param string $Manifest <p>Manifest v2.0 原文（JSON 字符串），作为 default 版本初始内容。ConnectorSet 非空时 Manifest 不可为空，否则返回 InvalidParameter</p>
     * @param array $ConnectorSet <p>该 Agent 最终绑定的连接器集合（全量覆盖语义）：缺省 = 不绑定连接器；非空 = 物化为 manifest v2 mcp_servers 网关条目。ConnectorSet 非空时 Manifest 不可为空，否则返回 InvalidParameter</p>
     * @param string $AccountId <p>绑定的 OneID 企业账号 ID。非空时必须是当前主账号已在企业授权表（t_managed_agent_enterprise_authorization）中授权的租户，否则返回 UnauthorizedOperation.AccountNotAuthorized。绑定后不可修改。TrimSpace 后长度 1~64 字符</p>
     * @param boolean $MemoryEnabled <p>记忆开关</p>
     * @param CapabilityIntro $CapabilityIntro <p>能力介绍（Agent 级属性，不跟版本）。结构为有序块数组 {Blocks:[...]}；缺省 / null / Blocks 为空数组 = 未配置，读侧回退 Description。最多 8 块、图片块 ≤6、视频块 ≤1、序列化后 ≤32 KB；图片/视频地址必须是 DescribeUploadCredential（Kind=PUBLIC）返回的 PublicUrl 前缀下的 http(s) 地址，否则返回 InvalidParameter.CapabilityIntro</p>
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
        if (array_key_exists("AgentName",$param) and $param["AgentName"] !== null) {
            $this->AgentName = $param["AgentName"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("AvatarUrl",$param) and $param["AvatarUrl"] !== null) {
            $this->AvatarUrl = $param["AvatarUrl"];
        }

        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = $param["Model"];
        }

        if (array_key_exists("Manifest",$param) and $param["Manifest"] !== null) {
            $this->Manifest = $param["Manifest"];
        }

        if (array_key_exists("ConnectorSet",$param) and $param["ConnectorSet"] !== null) {
            $this->ConnectorSet = [];
            foreach ($param["ConnectorSet"] as $key => $value){
                $obj = new ConnectorRefInput();
                $obj->deserialize($value);
                array_push($this->ConnectorSet, $obj);
            }
        }

        if (array_key_exists("AccountId",$param) and $param["AccountId"] !== null) {
            $this->AccountId = $param["AccountId"];
        }

        if (array_key_exists("MemoryEnabled",$param) and $param["MemoryEnabled"] !== null) {
            $this->MemoryEnabled = $param["MemoryEnabled"];
        }

        if (array_key_exists("CapabilityIntro",$param) and $param["CapabilityIntro"] !== null) {
            $this->CapabilityIntro = new CapabilityIntro();
            $this->CapabilityIntro->deserialize($param["CapabilityIntro"]);
        }
    }
}
