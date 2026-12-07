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
 * @method string getRuleID() 获取<p>风险检查项ID</p>
 * @method void setRuleID(string $RuleID) 设置<p>风险检查项ID</p>
 * @method string getProvider() 获取<p>云厂商名称</p>
 * @method void setProvider(string $Provider) 设置<p>云厂商名称</p>
 * @method string getInstanceType() 获取<p>实例类型</p>
 * @method void setInstanceType(string $InstanceType) 设置<p>实例类型</p>
 * @method string getRiskTitle() 获取<p>风险名称</p>
 * @method void setRiskTitle(string $RiskTitle) 设置<p>风险名称</p>
 * @method string getCheckType() 获取<p>检查类型</p><p>枚举值：</p><ul><li>network_security： 网络安全</li><li>data_security： 数据安全</li><li>account_security： 账号安全</li><li>basic_security： 基础安全</li><li>security_audit： 安全审计</li><li>config_security： 配置安全</li><li>auth_control： 鉴权管控</li><li>permission_control： 权限管控</li></ul>
 * @method void setCheckType(string $CheckType) 设置<p>检查类型</p><p>枚举值：</p><ul><li>network_security： 网络安全</li><li>data_security： 数据安全</li><li>account_security： 账号安全</li><li>basic_security： 基础安全</li><li>security_audit： 安全审计</li><li>config_security： 配置安全</li><li>auth_control： 鉴权管控</li><li>permission_control： 权限管控</li></ul>
 * @method string getRiskLevel() 获取<p>风险等级</p><p>枚举值：</p><ul><li>critical： 严重</li><li>high： 高</li><li>medium： 中</li><li>low： 低</li></ul>
 * @method void setRiskLevel(string $RiskLevel) 设置<p>风险等级</p><p>枚举值：</p><ul><li>critical： 严重</li><li>high： 高</li><li>medium： 中</li><li>low： 低</li></ul>
 * @method string getRiskInfluence() 获取<p>风险危害</p>
 * @method void setRiskInfluence(string $RiskInfluence) 设置<p>风险危害</p>
 * @method string getRiskFixAdvance() 获取<p>风险修复指引报告链接</p>
 * @method void setRiskFixAdvance(string $RiskFixAdvance) 设置<p>风险修复指引报告链接</p>
 * @method string getDispositionType() 获取<p>边界管控</p><p>枚举值：</p><ul><li>emergency： 紧急风险治理</li><li>expose： 边界管控</li><li>asset_weakness： 云资产加固</li><li>safety_protection： 安全防护提升</li><li>optimize： 深度优化</li></ul>
 * @method void setDispositionType(string $DispositionType) 设置<p>边界管控</p><p>枚举值：</p><ul><li>emergency： 紧急风险治理</li><li>expose： 边界管控</li><li>asset_weakness： 云资产加固</li><li>safety_protection： 安全防护提升</li><li>optimize： 深度优化</li></ul>
 */
class RiskRuleInfo extends AbstractModel
{
    /**
     * @var string <p>风险检查项ID</p>
     */
    public $RuleID;

    /**
     * @var string <p>云厂商名称</p>
     */
    public $Provider;

    /**
     * @var string <p>实例类型</p>
     */
    public $InstanceType;

    /**
     * @var string <p>风险名称</p>
     */
    public $RiskTitle;

    /**
     * @var string <p>检查类型</p><p>枚举值：</p><ul><li>network_security： 网络安全</li><li>data_security： 数据安全</li><li>account_security： 账号安全</li><li>basic_security： 基础安全</li><li>security_audit： 安全审计</li><li>config_security： 配置安全</li><li>auth_control： 鉴权管控</li><li>permission_control： 权限管控</li></ul>
     */
    public $CheckType;

    /**
     * @var string <p>风险等级</p><p>枚举值：</p><ul><li>critical： 严重</li><li>high： 高</li><li>medium： 中</li><li>low： 低</li></ul>
     */
    public $RiskLevel;

    /**
     * @var string <p>风险危害</p>
     */
    public $RiskInfluence;

    /**
     * @var string <p>风险修复指引报告链接</p>
     */
    public $RiskFixAdvance;

    /**
     * @var string <p>边界管控</p><p>枚举值：</p><ul><li>emergency： 紧急风险治理</li><li>expose： 边界管控</li><li>asset_weakness： 云资产加固</li><li>safety_protection： 安全防护提升</li><li>optimize： 深度优化</li></ul>
     */
    public $DispositionType;

    /**
     * @param string $RuleID <p>风险检查项ID</p>
     * @param string $Provider <p>云厂商名称</p>
     * @param string $InstanceType <p>实例类型</p>
     * @param string $RiskTitle <p>风险名称</p>
     * @param string $CheckType <p>检查类型</p><p>枚举值：</p><ul><li>network_security： 网络安全</li><li>data_security： 数据安全</li><li>account_security： 账号安全</li><li>basic_security： 基础安全</li><li>security_audit： 安全审计</li><li>config_security： 配置安全</li><li>auth_control： 鉴权管控</li><li>permission_control： 权限管控</li></ul>
     * @param string $RiskLevel <p>风险等级</p><p>枚举值：</p><ul><li>critical： 严重</li><li>high： 高</li><li>medium： 中</li><li>low： 低</li></ul>
     * @param string $RiskInfluence <p>风险危害</p>
     * @param string $RiskFixAdvance <p>风险修复指引报告链接</p>
     * @param string $DispositionType <p>边界管控</p><p>枚举值：</p><ul><li>emergency： 紧急风险治理</li><li>expose： 边界管控</li><li>asset_weakness： 云资产加固</li><li>safety_protection： 安全防护提升</li><li>optimize： 深度优化</li></ul>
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
        if (array_key_exists("RuleID",$param) and $param["RuleID"] !== null) {
            $this->RuleID = $param["RuleID"];
        }

        if (array_key_exists("Provider",$param) and $param["Provider"] !== null) {
            $this->Provider = $param["Provider"];
        }

        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("RiskTitle",$param) and $param["RiskTitle"] !== null) {
            $this->RiskTitle = $param["RiskTitle"];
        }

        if (array_key_exists("CheckType",$param) and $param["CheckType"] !== null) {
            $this->CheckType = $param["CheckType"];
        }

        if (array_key_exists("RiskLevel",$param) and $param["RiskLevel"] !== null) {
            $this->RiskLevel = $param["RiskLevel"];
        }

        if (array_key_exists("RiskInfluence",$param) and $param["RiskInfluence"] !== null) {
            $this->RiskInfluence = $param["RiskInfluence"];
        }

        if (array_key_exists("RiskFixAdvance",$param) and $param["RiskFixAdvance"] !== null) {
            $this->RiskFixAdvance = $param["RiskFixAdvance"];
        }

        if (array_key_exists("DispositionType",$param) and $param["DispositionType"] !== null) {
            $this->DispositionType = $param["DispositionType"];
        }
    }
}
