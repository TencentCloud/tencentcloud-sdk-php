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
 * 容器镜像构建指令风险白名单
 *
 * @method integer getRuleId() 获取<p>敏感信息白名单id</p>
 * @method void setRuleId(integer $RuleId) 设置<p>敏感信息白名单id</p>
 * @method integer getBuildRuleId() 获取<p>风险规则id</p>
 * @method void setBuildRuleId(integer $BuildRuleId) 设置<p>风险规则id</p>
 * @method string getRuleName() 获取<p>风险规则名</p>
 * @method void setRuleName(string $RuleName) 设置<p>风险规则名</p>
 * @method string getName() 获取<p>构建风险白名单名</p>
 * @method void setName(string $Name) 设置<p>构建风险白名单名</p>
 * @method string getOwnerAccountName() 获取<p>白名单所属账号名</p>
 * @method void setOwnerAccountName(string $OwnerAccountName) 设置<p>白名单所属账号名</p>
 * @method string getOwnerUin() 获取<p>白名单所属账号uin</p>
 * @method void setOwnerUin(string $OwnerUin) 设置<p>白名单所属账号uin</p>
 * @method integer getOwnerAppId() 获取<p>白名单所属账号appid</p>
 * @method void setOwnerAppId(integer $OwnerAppId) 设置<p>白名单所属账号appid</p>
 * @method string getRemark() 获取<p>备注</p>
 * @method void setRemark(string $Remark) 设置<p>备注</p>
 * @method integer getScope() 获取<p>白名单范围</p><p>枚举值：</p><ul><li>0： 自选镜像</li><li>1： 全部镜像</li></ul>
 * @method void setScope(integer $Scope) 设置<p>白名单范围</p><p>枚举值：</p><ul><li>0： 自选镜像</li><li>1： 全部镜像</li></ul>
 * @method integer getStatus() 获取<p>生效状态</p><p>枚举值：</p><ul><li>0： 白名单失效</li><li>1： 白名单生效</li></ul>
 * @method void setStatus(integer $Status) 设置<p>生效状态</p><p>枚举值：</p><ul><li>0： 白名单失效</li><li>1： 白名单生效</li></ul>
 * @method string getUpdateTime() 获取<p>更新时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>更新时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
 */
class ImageBuildRiskWhitelist extends AbstractModel
{
    /**
     * @var integer <p>敏感信息白名单id</p>
     */
    public $RuleId;

    /**
     * @var integer <p>风险规则id</p>
     */
    public $BuildRuleId;

    /**
     * @var string <p>风险规则名</p>
     */
    public $RuleName;

    /**
     * @var string <p>构建风险白名单名</p>
     */
    public $Name;

    /**
     * @var string <p>白名单所属账号名</p>
     */
    public $OwnerAccountName;

    /**
     * @var string <p>白名单所属账号uin</p>
     */
    public $OwnerUin;

    /**
     * @var integer <p>白名单所属账号appid</p>
     */
    public $OwnerAppId;

    /**
     * @var string <p>备注</p>
     */
    public $Remark;

    /**
     * @var integer <p>白名单范围</p><p>枚举值：</p><ul><li>0： 自选镜像</li><li>1： 全部镜像</li></ul>
     */
    public $Scope;

    /**
     * @var integer <p>生效状态</p><p>枚举值：</p><ul><li>0： 白名单失效</li><li>1： 白名单生效</li></ul>
     */
    public $Status;

    /**
     * @var string <p>更新时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
     */
    public $UpdateTime;

    /**
     * @param integer $RuleId <p>敏感信息白名单id</p>
     * @param integer $BuildRuleId <p>风险规则id</p>
     * @param string $RuleName <p>风险规则名</p>
     * @param string $Name <p>构建风险白名单名</p>
     * @param string $OwnerAccountName <p>白名单所属账号名</p>
     * @param string $OwnerUin <p>白名单所属账号uin</p>
     * @param integer $OwnerAppId <p>白名单所属账号appid</p>
     * @param string $Remark <p>备注</p>
     * @param integer $Scope <p>白名单范围</p><p>枚举值：</p><ul><li>0： 自选镜像</li><li>1： 全部镜像</li></ul>
     * @param integer $Status <p>生效状态</p><p>枚举值：</p><ul><li>0： 白名单失效</li><li>1： 白名单生效</li></ul>
     * @param string $UpdateTime <p>更新时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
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
        if (array_key_exists("RuleId",$param) and $param["RuleId"] !== null) {
            $this->RuleId = $param["RuleId"];
        }

        if (array_key_exists("BuildRuleId",$param) and $param["BuildRuleId"] !== null) {
            $this->BuildRuleId = $param["BuildRuleId"];
        }

        if (array_key_exists("RuleName",$param) and $param["RuleName"] !== null) {
            $this->RuleName = $param["RuleName"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("OwnerAccountName",$param) and $param["OwnerAccountName"] !== null) {
            $this->OwnerAccountName = $param["OwnerAccountName"];
        }

        if (array_key_exists("OwnerUin",$param) and $param["OwnerUin"] !== null) {
            $this->OwnerUin = $param["OwnerUin"];
        }

        if (array_key_exists("OwnerAppId",$param) and $param["OwnerAppId"] !== null) {
            $this->OwnerAppId = $param["OwnerAppId"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = $param["Scope"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }
    }
}
