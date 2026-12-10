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
namespace TencentCloud\Nexa\V20260713\Models;
use TencentCloud\Common\AbstractModel;

/**
 * <p>AccountInfo 实例账号信息 账号最大连接数限制与过期时间本期不支持，已从请求与响应中移除。</p>
 *
 * @method string getName() 获取<p>账号名</p>
 * @method void setName(string $Name) 设置<p>账号名</p>
 * @method string getHost() 获取<p>可登录主机，% 表示不限制来源</p>
 * @method void setHost(string $Host) 设置<p>可登录主机，% 表示不限制来源</p>
 * @method string getStatus() 获取<p>账号状态。取值：normal-正常、locked-已锁定（锁定后禁止登录，账号保留）</p>
 * @method void setStatus(string $Status) 设置<p>账号状态。取值：normal-正常、locked-已锁定（锁定后禁止登录，账号保留）</p>
 */
class AccountInfo extends AbstractModel
{
    /**
     * @var string <p>账号名</p>
     */
    public $Name;

    /**
     * @var string <p>可登录主机，% 表示不限制来源</p>
     */
    public $Host;

    /**
     * @var string <p>账号状态。取值：normal-正常、locked-已锁定（锁定后禁止登录，账号保留）</p>
     */
    public $Status;

    /**
     * @param string $Name <p>账号名</p>
     * @param string $Host <p>可登录主机，% 表示不限制来源</p>
     * @param string $Status <p>账号状态。取值：normal-正常、locked-已锁定（锁定后禁止登录，账号保留）</p>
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

        if (array_key_exists("Host",$param) and $param["Host"] !== null) {
            $this->Host = $param["Host"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }
    }
}
