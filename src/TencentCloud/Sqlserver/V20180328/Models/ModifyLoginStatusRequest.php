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
namespace TencentCloud\Sqlserver\V20180328\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyLoginStatus请求参数结构体
 *
 * @method string getInstanceId() 获取<p>实例ID</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例ID</p>
 * @method array getAccountSet() 获取<p>账号名列表，批量操作</p>
 * @method void setAccountSet(array $AccountSet) 设置<p>账号名列表，批量操作</p>
 * @method string getLoginStatus() 获取<p>操作类型：disable / enable</p><p>枚举值：</p><ul><li>禁用： disable </li><li>启用： enable</li></ul>
 * @method void setLoginStatus(string $LoginStatus) 设置<p>操作类型：disable / enable</p><p>枚举值：</p><ul><li>禁用： disable </li><li>启用： enable</li></ul>
 */
class ModifyLoginStatusRequest extends AbstractModel
{
    /**
     * @var string <p>实例ID</p>
     */
    public $InstanceId;

    /**
     * @var array <p>账号名列表，批量操作</p>
     */
    public $AccountSet;

    /**
     * @var string <p>操作类型：disable / enable</p><p>枚举值：</p><ul><li>禁用： disable </li><li>启用： enable</li></ul>
     */
    public $LoginStatus;

    /**
     * @param string $InstanceId <p>实例ID</p>
     * @param array $AccountSet <p>账号名列表，批量操作</p>
     * @param string $LoginStatus <p>操作类型：disable / enable</p><p>枚举值：</p><ul><li>禁用： disable </li><li>启用： enable</li></ul>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("AccountSet",$param) and $param["AccountSet"] !== null) {
            $this->AccountSet = $param["AccountSet"];
        }

        if (array_key_exists("LoginStatus",$param) and $param["LoginStatus"] !== null) {
            $this->LoginStatus = $param["LoginStatus"];
        }
    }
}
