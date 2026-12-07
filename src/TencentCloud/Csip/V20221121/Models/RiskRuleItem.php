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
 * 风险规则
 *
 * @method string getItemId() 获取<p>风险检查项ID</p>
 * @method void setItemId(string $ItemId) 设置<p>风险检查项ID</p>
 * @method string getProvider() 获取<p>云厂商名称</p>
 * @method void setProvider(string $Provider) 设置<p>云厂商名称</p>
 * @method string getInstanceType() 获取<p>实例类型</p>
 * @method void setInstanceType(string $InstanceType) 设置<p>实例类型</p>
 * @method string getInstanceName() 获取<p>实例类型名称</p>
 * @method void setInstanceName(string $InstanceName) 设置<p>实例类型名称</p>
 * @method string getRiskTitle() 获取<p>风险名称</p>
 * @method void setRiskTitle(string $RiskTitle) 设置<p>风险名称</p>
 * @method string getCheckType() 获取<p>检查类型</p><p>枚举值：</p><ul><li>network_security： 网络安全</li><li>data_security： 数据安全</li><li>account_security： 账号安全</li><li>basic_security： 基础安全</li><li>security_audit： 安全审计</li><li>config_security： 配置安全</li><li>auth_control： 鉴权管控</li><li>permission_control： 鉴权管控</li></ul>
 * @method void setCheckType(string $CheckType) 设置<p>检查类型</p><p>枚举值：</p><ul><li>network_security： 网络安全</li><li>data_security： 数据安全</li><li>account_security： 账号安全</li><li>basic_security： 基础安全</li><li>security_audit： 安全审计</li><li>config_security： 配置安全</li><li>auth_control： 鉴权管控</li><li>permission_control： 鉴权管控</li></ul>
 * @method string getSeverity() 获取<p>风险等级</p><p>枚举值：</p><ul><li>critical： 严重</li><li>high： 高</li><li>medium： 中</li><li>low： 低</li></ul>
 * @method void setSeverity(string $Severity) 设置<p>风险等级</p><p>枚举值：</p><ul><li>critical： 严重</li><li>high： 高</li><li>medium： 中</li><li>low： 低</li></ul>
 * @method string getRiskInfluence() 获取<p>风险危害</p>
 * @method void setRiskInfluence(string $RiskInfluence) 设置<p>风险危害</p>
 */
class RiskRuleItem extends AbstractModel
{
    /**
     * @var string <p>风险检查项ID</p>
     */
    public $ItemId;

    /**
     * @var string <p>云厂商名称</p>
     */
    public $Provider;

    /**
     * @var string <p>实例类型</p>
     */
    public $InstanceType;

    /**
     * @var string <p>实例类型名称</p>
     */
    public $InstanceName;

    /**
     * @var string <p>风险名称</p>
     */
    public $RiskTitle;

    /**
     * @var string <p>检查类型</p><p>枚举值：</p><ul><li>network_security： 网络安全</li><li>data_security： 数据安全</li><li>account_security： 账号安全</li><li>basic_security： 基础安全</li><li>security_audit： 安全审计</li><li>config_security： 配置安全</li><li>auth_control： 鉴权管控</li><li>permission_control： 鉴权管控</li></ul>
     */
    public $CheckType;

    /**
     * @var string <p>风险等级</p><p>枚举值：</p><ul><li>critical： 严重</li><li>high： 高</li><li>medium： 中</li><li>low： 低</li></ul>
     */
    public $Severity;

    /**
     * @var string <p>风险危害</p>
     */
    public $RiskInfluence;

    /**
     * @param string $ItemId <p>风险检查项ID</p>
     * @param string $Provider <p>云厂商名称</p>
     * @param string $InstanceType <p>实例类型</p>
     * @param string $InstanceName <p>实例类型名称</p>
     * @param string $RiskTitle <p>风险名称</p>
     * @param string $CheckType <p>检查类型</p><p>枚举值：</p><ul><li>network_security： 网络安全</li><li>data_security： 数据安全</li><li>account_security： 账号安全</li><li>basic_security： 基础安全</li><li>security_audit： 安全审计</li><li>config_security： 配置安全</li><li>auth_control： 鉴权管控</li><li>permission_control： 鉴权管控</li></ul>
     * @param string $Severity <p>风险等级</p><p>枚举值：</p><ul><li>critical： 严重</li><li>high： 高</li><li>medium： 中</li><li>low： 低</li></ul>
     * @param string $RiskInfluence <p>风险危害</p>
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
        if (array_key_exists("ItemId",$param) and $param["ItemId"] !== null) {
            $this->ItemId = $param["ItemId"];
        }

        if (array_key_exists("Provider",$param) and $param["Provider"] !== null) {
            $this->Provider = $param["Provider"];
        }

        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("RiskTitle",$param) and $param["RiskTitle"] !== null) {
            $this->RiskTitle = $param["RiskTitle"];
        }

        if (array_key_exists("CheckType",$param) and $param["CheckType"] !== null) {
            $this->CheckType = $param["CheckType"];
        }

        if (array_key_exists("Severity",$param) and $param["Severity"] !== null) {
            $this->Severity = $param["Severity"];
        }

        if (array_key_exists("RiskInfluence",$param) and $param["RiskInfluence"] !== null) {
            $this->RiskInfluence = $param["RiskInfluence"];
        }
    }
}
