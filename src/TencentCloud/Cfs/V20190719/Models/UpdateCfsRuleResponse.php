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
 * UpdateCfsRule返回参数结构体
 *
 * @method string getPGroupId() 获取<p>权限组 ID</p>
 * @method void setPGroupId(string $PGroupId) 设置<p>权限组 ID</p>
 * @method string getRuleId() 获取<p>规则 ID</p>
 * @method void setRuleId(string $RuleId) 设置<p>规则 ID</p>
 * @method string getAuthClientIp() 获取<p>允许访问的客户端 IP 或者 IP 段</p>
 * @method void setAuthClientIp(string $AuthClientIp) 设置<p>允许访问的客户端 IP 或者 IP 段</p>
 * @method string getRWPermission() 获取<p>读写权限</p>
 * @method void setRWPermission(string $RWPermission) 设置<p>读写权限</p>
 * @method string getUserPermission() 获取<p>用户权限</p>
 * @method void setUserPermission(string $UserPermission) 设置<p>用户权限</p>
 * @method integer getPriority() 获取<p>优先级</p>
 * @method void setPriority(integer $Priority) 设置<p>优先级</p>
 * @method string getRuleDescription() 获取<p>权限组规则备注描述</p>
 * @method void setRuleDescription(string $RuleDescription) 设置<p>权限组规则备注描述</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class UpdateCfsRuleResponse extends AbstractModel
{
    /**
     * @var string <p>权限组 ID</p>
     */
    public $PGroupId;

    /**
     * @var string <p>规则 ID</p>
     */
    public $RuleId;

    /**
     * @var string <p>允许访问的客户端 IP 或者 IP 段</p>
     */
    public $AuthClientIp;

    /**
     * @var string <p>读写权限</p>
     */
    public $RWPermission;

    /**
     * @var string <p>用户权限</p>
     */
    public $UserPermission;

    /**
     * @var integer <p>优先级</p>
     */
    public $Priority;

    /**
     * @var string <p>权限组规则备注描述</p>
     */
    public $RuleDescription;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $PGroupId <p>权限组 ID</p>
     * @param string $RuleId <p>规则 ID</p>
     * @param string $AuthClientIp <p>允许访问的客户端 IP 或者 IP 段</p>
     * @param string $RWPermission <p>读写权限</p>
     * @param string $UserPermission <p>用户权限</p>
     * @param integer $Priority <p>优先级</p>
     * @param string $RuleDescription <p>权限组规则备注描述</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("PGroupId",$param) and $param["PGroupId"] !== null) {
            $this->PGroupId = $param["PGroupId"];
        }

        if (array_key_exists("RuleId",$param) and $param["RuleId"] !== null) {
            $this->RuleId = $param["RuleId"];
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

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
