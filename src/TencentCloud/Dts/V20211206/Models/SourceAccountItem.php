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
namespace TencentCloud\Dts\V20211206\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 账号信息
 *
 * @method string getAccount() 获取<p>账号</p>
 * @method void setAccount(string $Account) 设置<p>账号</p>
 * @method string getGrants() 获取<p>权限</p>
 * @method void setGrants(string $Grants) 设置<p>权限</p>
 */
class SourceAccountItem extends AbstractModel
{
    /**
     * @var string <p>账号</p>
     */
    public $Account;

    /**
     * @var string <p>权限</p>
     */
    public $Grants;

    /**
     * @param string $Account <p>账号</p>
     * @param string $Grants <p>权限</p>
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
        if (array_key_exists("Account",$param) and $param["Account"] !== null) {
            $this->Account = $param["Account"];
        }

        if (array_key_exists("Grants",$param) and $param["Grants"] !== null) {
            $this->Grants = $param["Grants"];
        }
    }
}
