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
namespace TencentCloud\Cfs\V20190719\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 入参权限组规则列表
 *
 * @method string getAuthClientIp() 获取<p>允许访问的客户端IP</p>
 * @method void setAuthClientIp(string $AuthClientIp) 设置<p>允许访问的客户端IP</p>
 * @method string getRWPermission() 获取<p>读写权限, ro为只读，rw为读写</p>
 * @method void setRWPermission(string $RWPermission) 设置<p>读写权限, ro为只读，rw为读写</p>
 * @method string getUserPermission() 获取<p>用户权限。其中all_squash为所有访问用户都会被映射为匿名用户或用户组；no_all_squash为访问用户会先与本机用户匹配，匹配失败后再映射为匿名用户或用户组；root_squash为将来访的root用户映射为匿名用户或用户组；no_root_squash为来访的root用户保持root帐号权限。</p>
 * @method void setUserPermission(string $UserPermission) 设置<p>用户权限。其中all_squash为所有访问用户都会被映射为匿名用户或用户组；no_all_squash为访问用户会先与本机用户匹配，匹配失败后再映射为匿名用户或用户组；root_squash为将来访的root用户映射为匿名用户或用户组；no_root_squash为来访的root用户保持root帐号权限。</p>
 * @method integer getPriority() 获取<p>规则优先级，1-100。 其中 1 为最高，100为最低</p>
 * @method void setPriority(integer $Priority) 设置<p>规则优先级，1-100。 其中 1 为最高，100为最低</p>
 * @method string getRuleDescription() 获取<p>权限组规则备注</p><p>入参限制：1-255个字符</p>
 * @method void setRuleDescription(string $RuleDescription) 设置<p>权限组规则备注</p><p>入参限制：1-255个字符</p>
 */
class InputPermissionGroupRules extends AbstractModel
{
    /**
     * @var string <p>允许访问的客户端IP</p>
     */
    public $AuthClientIp;

    /**
     * @var string <p>读写权限, ro为只读，rw为读写</p>
     */
    public $RWPermission;

    /**
     * @var string <p>用户权限。其中all_squash为所有访问用户都会被映射为匿名用户或用户组；no_all_squash为访问用户会先与本机用户匹配，匹配失败后再映射为匿名用户或用户组；root_squash为将来访的root用户映射为匿名用户或用户组；no_root_squash为来访的root用户保持root帐号权限。</p>
     */
    public $UserPermission;

    /**
     * @var integer <p>规则优先级，1-100。 其中 1 为最高，100为最低</p>
     */
    public $Priority;

    /**
     * @var string <p>权限组规则备注</p><p>入参限制：1-255个字符</p>
     */
    public $RuleDescription;

    /**
     * @param string $AuthClientIp <p>允许访问的客户端IP</p>
     * @param string $RWPermission <p>读写权限, ro为只读，rw为读写</p>
     * @param string $UserPermission <p>用户权限。其中all_squash为所有访问用户都会被映射为匿名用户或用户组；no_all_squash为访问用户会先与本机用户匹配，匹配失败后再映射为匿名用户或用户组；root_squash为将来访的root用户映射为匿名用户或用户组；no_root_squash为来访的root用户保持root帐号权限。</p>
     * @param integer $Priority <p>规则优先级，1-100。 其中 1 为最高，100为最低</p>
     * @param string $RuleDescription <p>权限组规则备注</p><p>入参限制：1-255个字符</p>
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
        if (array_key_exists("AuthClientIp",$param) and $param["AuthClientIp"] !== null) {
            $this->AuthClientIp = $param["AuthClientIp"];
        }

        if (array_key_exists("RWPermission",$param) and $param["RWPermission"] !== null) {
            $this->RWPermission = $param["RWPermission"];
        }

        if (array_key_exists("UserPermission",$param) and $param["UserPermission"] !== null) {
            $this->UserPermission = $param["UserPermission"];
        }

        if (array_key_exists("Priority",$param) and $param["Priority"] !== null) {
            $this->Priority = $param["Priority"];
        }

        if (array_key_exists("RuleDescription",$param) and $param["RuleDescription"] !== null) {
            $this->RuleDescription = $param["RuleDescription"];
        }
    }
}
