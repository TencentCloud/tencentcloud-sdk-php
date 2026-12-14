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
 * 概览页沙箱模块统计（资产口径仅主机）
 *
 * @method string getName() 获取<p>沙箱模块名</p><p>枚举值：</p><ul><li>ACL：访问控制</li><li>DLP：数据防泄漏</li><li>LLM_AUDIT：LLM 审计</li></ul>
 * @method void setName(string $Name) 设置<p>沙箱模块名</p><p>枚举值：</p><ul><li>ACL：访问控制</li><li>DLP：数据防泄漏</li><li>LLM_AUDIT：LLM 审计</li></ul>
 * @method integer getRuleEnabledCount() 获取<p>已开启规则数</p>
 * @method void setRuleEnabledCount(integer $RuleEnabledCount) 设置<p>已开启规则数</p>
 * @method integer getRuleCount() 获取<p>规则总数，即未删除的自定义规则数</p>
 * @method void setRuleCount(integer $RuleCount) 设置<p>规则总数，即未删除的自定义规则数</p>
 * @method integer getAssetEnabledCount() 获取<p>已生效资产数，即至少被该模块一条已开启的主机规则覆盖的主机数</p>
 * @method void setAssetEnabledCount(integer $AssetEnabledCount) 设置<p>已生效资产数，即至少被该模块一条已开启的主机规则覆盖的主机数</p>
 * @method integer getAssetCount() 获取<p>资产总数，即 AI Agent 主机数</p>
 * @method void setAssetCount(integer $AssetCount) 设置<p>资产总数，即 AI Agent 主机数</p>
 * @method integer getAlertCount() 获取<p>未处理告警数</p>
 * @method void setAlertCount(integer $AlertCount) 设置<p>未处理告警数</p>
 * @method integer getAlertNewCount() 获取<p>今日新增告警数，按告警首次产生时间统计</p>
 * @method void setAlertNewCount(integer $AlertNewCount) 设置<p>今日新增告警数，按告警首次产生时间统计</p>
 */
class SandboxStat extends AbstractModel
{
    /**
     * @var string <p>沙箱模块名</p><p>枚举值：</p><ul><li>ACL：访问控制</li><li>DLP：数据防泄漏</li><li>LLM_AUDIT：LLM 审计</li></ul>
     */
    public $Name;

    /**
     * @var integer <p>已开启规则数</p>
     */
    public $RuleEnabledCount;

    /**
     * @var integer <p>规则总数，即未删除的自定义规则数</p>
     */
    public $RuleCount;

    /**
     * @var integer <p>已生效资产数，即至少被该模块一条已开启的主机规则覆盖的主机数</p>
     */
    public $AssetEnabledCount;

    /**
     * @var integer <p>资产总数，即 AI Agent 主机数</p>
     */
    public $AssetCount;

    /**
     * @var integer <p>未处理告警数</p>
     */
    public $AlertCount;

    /**
     * @var integer <p>今日新增告警数，按告警首次产生时间统计</p>
     */
    public $AlertNewCount;

    /**
     * @param string $Name <p>沙箱模块名</p><p>枚举值：</p><ul><li>ACL：访问控制</li><li>DLP：数据防泄漏</li><li>LLM_AUDIT：LLM 审计</li></ul>
     * @param integer $RuleEnabledCount <p>已开启规则数</p>
     * @param integer $RuleCount <p>规则总数，即未删除的自定义规则数</p>
     * @param integer $AssetEnabledCount <p>已生效资产数，即至少被该模块一条已开启的主机规则覆盖的主机数</p>
     * @param integer $AssetCount <p>资产总数，即 AI Agent 主机数</p>
     * @param integer $AlertCount <p>未处理告警数</p>
     * @param integer $AlertNewCount <p>今日新增告警数，按告警首次产生时间统计</p>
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("RuleEnabledCount",$param) and $param["RuleEnabledCount"] !== null) {
            $this->RuleEnabledCount = $param["RuleEnabledCount"];
        }

        if (array_key_exists("RuleCount",$param) and $param["RuleCount"] !== null) {
            $this->RuleCount = $param["RuleCount"];
        }

        if (array_key_exists("AssetEnabledCount",$param) and $param["AssetEnabledCount"] !== null) {
            $this->AssetEnabledCount = $param["AssetEnabledCount"];
        }

        if (array_key_exists("AssetCount",$param) and $param["AssetCount"] !== null) {
            $this->AssetCount = $param["AssetCount"];
        }

        if (array_key_exists("AlertCount",$param) and $param["AlertCount"] !== null) {
            $this->AlertCount = $param["AlertCount"];
        }

        if (array_key_exists("AlertNewCount",$param) and $param["AlertNewCount"] !== null) {
            $this->AlertNewCount = $param["AlertNewCount"];
        }
    }
}
