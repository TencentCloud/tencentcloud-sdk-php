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
namespace TencentCloud\Ssm\V20190923\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 凭据账户信息
 *
 * @method string getAccountUin() 获取
 * @method void setAccountUin(string $AccountUin) 设置
 * @method string getAccountName() 获取
 * @method void setAccountName(string $AccountName) 设置
 * @method string getAccountAppID() 获取
 * @method void setAccountAppID(string $AccountAppID) 设置
 */
class SecretAccount extends AbstractModel
{
    /**
     * @var string 
     */
    public $AccountUin;

    /**
     * @var string 
     */
    public $AccountName;

    /**
     * @var string 
     */
    public $AccountAppID;

    /**
     * @param string $AccountUin 
     * @param string $AccountName 
     * @param string $AccountAppID 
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
        if (array_key_exists("AccountUin",$param) and $param["AccountUin"] !== null) {
            $this->AccountUin = $param["AccountUin"];
        }

        if (array_key_exists("AccountName",$param) and $param["AccountName"] !== null) {
            $this->AccountName = $param["AccountName"];
        }

        if (array_key_exists("AccountAppID",$param) and $param["AccountAppID"] !== null) {
            $this->AccountAppID = $param["AccountAppID"];
        }
    }
}
