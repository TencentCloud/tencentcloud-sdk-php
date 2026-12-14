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
 * 主机列表中单台主机的沙箱模块统计
 *
 * @method string getName() 获取<p>沙箱模块名</p><p>枚举值：</p><ul><li>ACL：访问控制</li><li>DLP：数据防泄漏</li><li>LLM_AUDIT：LLM 审计</li></ul>
 * @method void setName(string $Name) 设置<p>沙箱模块名</p><p>枚举值：</p><ul><li>ACL：访问控制</li><li>DLP：数据防泄漏</li><li>LLM_AUDIT：LLM 审计</li></ul>
 * @method string getStatus() 获取<p>该模块规则在本主机的生效状态</p><p>枚举值：</p><ul><li>ON：有已开启规则覆盖该主机</li><li>OFF：无已开启规则覆盖该主机</li></ul>
 * @method void setStatus(string $Status) 设置<p>该模块规则在本主机的生效状态</p><p>枚举值：</p><ul><li>ON：有已开启规则覆盖该主机</li><li>OFF：无已开启规则覆盖该主机</li></ul>
 * @method integer getRuleCount() 获取<p>覆盖该主机的主机规则数（未删除，含已关闭）</p>
 * @method void setRuleCount(integer $RuleCount) 设置<p>覆盖该主机的主机规则数（未删除，含已关闭）</p>
 * @method integer getAlertCount() 获取<p>该主机的未处理告警数</p>
 * @method void setAlertCount(integer $AlertCount) 设置<p>该主机的未处理告警数</p>
 */
class SandboxHostStat extends AbstractModel
{
    /**
     * @var string <p>沙箱模块名</p><p>枚举值：</p><ul><li>ACL：访问控制</li><li>DLP：数据防泄漏</li><li>LLM_AUDIT：LLM 审计</li></ul>
     */
    public $Name;

    /**
     * @var string <p>该模块规则在本主机的生效状态</p><p>枚举值：</p><ul><li>ON：有已开启规则覆盖该主机</li><li>OFF：无已开启规则覆盖该主机</li></ul>
     */
    public $Status;

    /**
     * @var integer <p>覆盖该主机的主机规则数（未删除，含已关闭）</p>
     */
    public $RuleCount;

    /**
     * @var integer <p>该主机的未处理告警数</p>
     */
    public $AlertCount;

    /**
     * @param string $Name <p>沙箱模块名</p><p>枚举值：</p><ul><li>ACL：访问控制</li><li>DLP：数据防泄漏</li><li>LLM_AUDIT：LLM 审计</li></ul>
     * @param string $Status <p>该模块规则在本主机的生效状态</p><p>枚举值：</p><ul><li>ON：有已开启规则覆盖该主机</li><li>OFF：无已开启规则覆盖该主机</li></ul>
     * @param integer $RuleCount <p>覆盖该主机的主机规则数（未删除，含已关闭）</p>
     * @param integer $AlertCount <p>该主机的未处理告警数</p>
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

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("RuleCount",$param) and $param["RuleCount"] !== null) {
            $this->RuleCount = $param["RuleCount"];
        }

        if (array_key_exists("AlertCount",$param) and $param["AlertCount"] !== null) {
            $this->AlertCount = $param["AlertCount"];
        }
    }
}
