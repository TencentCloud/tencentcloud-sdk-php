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
namespace TencentCloud\Cdb\V20170320\Models;
use TencentCloud\Common\AbstractModel;

/**
 * UnlockAccount请求参数结构体
 *
 * @method string getInstanceId() 获取<p>实例ID，格式如：cdb-c1nl9rpv</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例ID，格式如：cdb-c1nl9rpv</p>
 * @method array getAccounts() 获取<p>待解锁的账号列表，支持批量操作</p>
 * @method void setAccounts(array $Accounts) 设置<p>待解锁的账号列表，支持批量操作</p>
 */
class UnlockAccountRequest extends AbstractModel
{
    /**
     * @var string <p>实例ID，格式如：cdb-c1nl9rpv</p>
     */
    public $InstanceId;

    /**
     * @var array <p>待解锁的账号列表，支持批量操作</p>
     */
    public $Accounts;

    /**
     * @param string $InstanceId <p>实例ID，格式如：cdb-c1nl9rpv</p>
     * @param array $Accounts <p>待解锁的账号列表，支持批量操作</p>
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

        if (array_key_exists("Accounts",$param) and $param["Accounts"] !== null) {
            $this->Accounts = [];
            foreach ($param["Accounts"] as $key => $value){
                $obj = new Account();
                $obj->deserialize($value);
                array_push($this->Accounts, $obj);
            }
        }
    }
}
