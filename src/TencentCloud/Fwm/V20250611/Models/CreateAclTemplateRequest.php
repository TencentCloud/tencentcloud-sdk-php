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
namespace TencentCloud\Fwm\V20250611\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateAclTemplate请求参数结构体
 *
 * @method integer getScope() 获取<p>可使用范围: 1-边界防火墙(互联网/VPC/NAT), 2-企业安全组。不传默认1</p>
 * @method void setScope(integer $Scope) 设置<p>可使用范围: 1-边界防火墙(互联网/VPC/NAT), 2-企业安全组。不传默认1</p>
 * @method integer getTemplateType() 获取<p>模板类型 1-IP, 5-域名, 6-端口</p><p>枚举值：</p><ul><li>1： IP</li><li>5： 域名</li><li>6： 端口</li></ul>
 * @method void setTemplateType(integer $TemplateType) 设置<p>模板类型 1-IP, 5-域名, 6-端口</p><p>枚举值：</p><ul><li>1： IP</li><li>5： 域名</li><li>6： 端口</li></ul>
 * @method string getTemplateName() 获取<p>模板名称</p>
 * @method void setTemplateName(string $TemplateName) 设置<p>模板名称</p>
 * @method string getTemplateDesc() 获取<p>模板描述</p>
 * @method void setTemplateDesc(string $TemplateDesc) 设置<p>模板描述</p>
 * @method string getTemplateContent() 获取<p>模板内容</p>
 * @method void setTemplateContent(string $TemplateContent) 设置<p>模板内容</p>
 * @method string getProtocolType() 获取<p>协议类型(端口模板专用): TCP/UDP/ANY。非端口模板留空</p>
 * @method void setProtocolType(string $ProtocolType) 设置<p>协议类型(端口模板专用): TCP/UDP/ANY。非端口模板留空</p>
 * @method integer getIpVersion() 获取<p>IP版本(IP模板专用): 0-IPv4, 1-IPv6。非IP模板留0</p>
 * @method void setIpVersion(integer $IpVersion) 设置<p>IP版本(IP模板专用): 0-IPv4, 1-IPv6。非IP模板留0</p>
 */
class CreateAclTemplateRequest extends AbstractModel
{
    /**
     * @var integer <p>可使用范围: 1-边界防火墙(互联网/VPC/NAT), 2-企业安全组。不传默认1</p>
     */
    public $Scope;

    /**
     * @var integer <p>模板类型 1-IP, 5-域名, 6-端口</p><p>枚举值：</p><ul><li>1： IP</li><li>5： 域名</li><li>6： 端口</li></ul>
     */
    public $TemplateType;

    /**
     * @var string <p>模板名称</p>
     */
    public $TemplateName;

    /**
     * @var string <p>模板描述</p>
     */
    public $TemplateDesc;

    /**
     * @var string <p>模板内容</p>
     */
    public $TemplateContent;

    /**
     * @var string <p>协议类型(端口模板专用): TCP/UDP/ANY。非端口模板留空</p>
     */
    public $ProtocolType;

    /**
     * @var integer <p>IP版本(IP模板专用): 0-IPv4, 1-IPv6。非IP模板留0</p>
     */
    public $IpVersion;

    /**
     * @param integer $Scope <p>可使用范围: 1-边界防火墙(互联网/VPC/NAT), 2-企业安全组。不传默认1</p>
     * @param integer $TemplateType <p>模板类型 1-IP, 5-域名, 6-端口</p><p>枚举值：</p><ul><li>1： IP</li><li>5： 域名</li><li>6： 端口</li></ul>
     * @param string $TemplateName <p>模板名称</p>
     * @param string $TemplateDesc <p>模板描述</p>
     * @param string $TemplateContent <p>模板内容</p>
     * @param string $ProtocolType <p>协议类型(端口模板专用): TCP/UDP/ANY。非端口模板留空</p>
     * @param integer $IpVersion <p>IP版本(IP模板专用): 0-IPv4, 1-IPv6。非IP模板留0</p>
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
        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = $param["Scope"];
        }

        if (array_key_exists("TemplateType",$param) and $param["TemplateType"] !== null) {
            $this->TemplateType = $param["TemplateType"];
        }

        if (array_key_exists("TemplateName",$param) and $param["TemplateName"] !== null) {
            $this->TemplateName = $param["TemplateName"];
        }

        if (array_key_exists("TemplateDesc",$param) and $param["TemplateDesc"] !== null) {
            $this->TemplateDesc = $param["TemplateDesc"];
        }

        if (array_key_exists("TemplateContent",$param) and $param["TemplateContent"] !== null) {
            $this->TemplateContent = $param["TemplateContent"];
        }

        if (array_key_exists("ProtocolType",$param) and $param["ProtocolType"] !== null) {
            $this->ProtocolType = $param["ProtocolType"];
        }

        if (array_key_exists("IpVersion",$param) and $param["IpVersion"] !== null) {
            $this->IpVersion = $param["IpVersion"];
        }
    }
}
