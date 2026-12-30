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
 * 共享地址模板信息，用于列表页返回单条模板
 *
 * @method string getTemplateId() 获取<p>模板Id</p>
 * @method void setTemplateId(string $TemplateId) 设置<p>模板Id</p>
 * @method integer getTemplateType() 获取<p>模板类型</p><p>枚举值：</p><ul><li>1： IP模板</li><li>5： 域名模板</li><li>6： 端口模板</li></ul>
 * @method void setTemplateType(integer $TemplateType) 设置<p>模板类型</p><p>枚举值：</p><ul><li>1： IP模板</li><li>5： 域名模板</li><li>6： 端口模板</li></ul>
 * @method integer getScope() 获取<p>可使用范围: 1-边界防火墙, 2-企业安全组</p>
 * @method void setScope(integer $Scope) 设置<p>可使用范围: 1-边界防火墙, 2-企业安全组</p>
 * @method string getTemplateName() 获取<p>模板名称</p>
 * @method void setTemplateName(string $TemplateName) 设置<p>模板名称</p>
 * @method string getTemplateContent() 获取<p>模板内容</p>
 * @method void setTemplateContent(string $TemplateContent) 设置<p>模板内容</p>
 * @method array getReplicas() 获取<p>模板副本列表</p>
 * @method void setReplicas(array $Replicas) 设置<p>模板副本列表</p>
 * @method string getProtocolType() 获取<p>协议类型(端口模板专用): TCP/UDP/ANY</p>
 * @method void setProtocolType(string $ProtocolType) 设置<p>协议类型(端口模板专用): TCP/UDP/ANY</p>
 * @method integer getIpVersion() 获取<p>IP版本(IP模板专用): 0-IPv4, 1-IPv6</p>
 * @method void setIpVersion(integer $IpVersion) 设置<p>IP版本(IP模板专用): 0-IPv4, 1-IPv6</p>
 * @method string getTemplateDesc() 获取<p>模板描述</p>
 * @method void setTemplateDesc(string $TemplateDesc) 设置<p>模板描述</p>
 * @method integer getItemCount() 获取<p>模板条目数量</p>
 * @method void setItemCount(integer $ItemCount) 设置<p>模板条目数量</p>
 * @method array getRelatedRules() 获取<p>关联规则</p>
 * @method void setRelatedRules(array $RelatedRules) 设置<p>关联规则</p>
 * @method array getRelatedRuleGroups() 获取<p>关联规则组</p>
 * @method void setRelatedRuleGroups(array $RelatedRuleGroups) 设置<p>关联规则组</p>
 * @method string getCreateTime() 获取<p>创建时间</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间</p>
 * @method string getUpdateTime() 获取<p>更新时间</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>更新时间</p>
 */
class AclTemplateInfo extends AbstractModel
{
    /**
     * @var string <p>模板Id</p>
     */
    public $TemplateId;

    /**
     * @var integer <p>模板类型</p><p>枚举值：</p><ul><li>1： IP模板</li><li>5： 域名模板</li><li>6： 端口模板</li></ul>
     */
    public $TemplateType;

    /**
     * @var integer <p>可使用范围: 1-边界防火墙, 2-企业安全组</p>
     */
    public $Scope;

    /**
     * @var string <p>模板名称</p>
     */
    public $TemplateName;

    /**
     * @var string <p>模板内容</p>
     */
    public $TemplateContent;

    /**
     * @var array <p>模板副本列表</p>
     */
    public $Replicas;

    /**
     * @var string <p>协议类型(端口模板专用): TCP/UDP/ANY</p>
     */
    public $ProtocolType;

    /**
     * @var integer <p>IP版本(IP模板专用): 0-IPv4, 1-IPv6</p>
     */
    public $IpVersion;

    /**
     * @var string <p>模板描述</p>
     */
    public $TemplateDesc;

    /**
     * @var integer <p>模板条目数量</p>
     */
    public $ItemCount;

    /**
     * @var array <p>关联规则</p>
     */
    public $RelatedRules;

    /**
     * @var array <p>关联规则组</p>
     */
    public $RelatedRuleGroups;

    /**
     * @var string <p>创建时间</p>
     */
    public $CreateTime;

    /**
     * @var string <p>更新时间</p>
     */
    public $UpdateTime;

    /**
     * @param string $TemplateId <p>模板Id</p>
     * @param integer $TemplateType <p>模板类型</p><p>枚举值：</p><ul><li>1： IP模板</li><li>5： 域名模板</li><li>6： 端口模板</li></ul>
     * @param integer $Scope <p>可使用范围: 1-边界防火墙, 2-企业安全组</p>
     * @param string $TemplateName <p>模板名称</p>
     * @param string $TemplateContent <p>模板内容</p>
     * @param array $Replicas <p>模板副本列表</p>
     * @param string $ProtocolType <p>协议类型(端口模板专用): TCP/UDP/ANY</p>
     * @param integer $IpVersion <p>IP版本(IP模板专用): 0-IPv4, 1-IPv6</p>
     * @param string $TemplateDesc <p>模板描述</p>
     * @param integer $ItemCount <p>模板条目数量</p>
     * @param array $RelatedRules <p>关联规则</p>
     * @param array $RelatedRuleGroups <p>关联规则组</p>
     * @param string $CreateTime <p>创建时间</p>
     * @param string $UpdateTime <p>更新时间</p>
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
        if (array_key_exists("TemplateId",$param) and $param["TemplateId"] !== null) {
            $this->TemplateId = $param["TemplateId"];
        }

        if (array_key_exists("TemplateType",$param) and $param["TemplateType"] !== null) {
            $this->TemplateType = $param["TemplateType"];
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = $param["Scope"];
        }

        if (array_key_exists("TemplateName",$param) and $param["TemplateName"] !== null) {
            $this->TemplateName = $param["TemplateName"];
        }

        if (array_key_exists("TemplateContent",$param) and $param["TemplateContent"] !== null) {
            $this->TemplateContent = $param["TemplateContent"];
        }

        if (array_key_exists("Replicas",$param) and $param["Replicas"] !== null) {
            $this->Replicas = [];
            foreach ($param["Replicas"] as $key => $value){
                $obj = new AclTemplateReplica();
                $obj->deserialize($value);
                array_push($this->Replicas, $obj);
            }
        }

        if (array_key_exists("ProtocolType",$param) and $param["ProtocolType"] !== null) {
            $this->ProtocolType = $param["ProtocolType"];
        }

        if (array_key_exists("IpVersion",$param) and $param["IpVersion"] !== null) {
            $this->IpVersion = $param["IpVersion"];
        }

        if (array_key_exists("TemplateDesc",$param) and $param["TemplateDesc"] !== null) {
            $this->TemplateDesc = $param["TemplateDesc"];
        }

        if (array_key_exists("ItemCount",$param) and $param["ItemCount"] !== null) {
            $this->ItemCount = $param["ItemCount"];
        }

        if (array_key_exists("RelatedRules",$param) and $param["RelatedRules"] !== null) {
            $this->RelatedRules = [];
            foreach ($param["RelatedRules"] as $key => $value){
                $obj = new AclRuleRef();
                $obj->deserialize($value);
                array_push($this->RelatedRules, $obj);
            }
        }

        if (array_key_exists("RelatedRuleGroups",$param) and $param["RelatedRuleGroups"] !== null) {
            $this->RelatedRuleGroups = [];
            foreach ($param["RelatedRuleGroups"] as $key => $value){
                $obj = new AclRuleGroupRef();
                $obj->deserialize($value);
                array_push($this->RelatedRuleGroups, $obj);
            }
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }
    }
}
