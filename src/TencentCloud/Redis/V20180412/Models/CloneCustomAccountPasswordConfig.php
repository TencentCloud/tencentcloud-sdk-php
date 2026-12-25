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
namespace TencentCloud\Redis\V20180412\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 克隆实例接口选择克隆账号配置
 *
 * @method string getAccountName() 获取<p>自定义账号名称</p>
 * @method void setAccountName(string $AccountName) 设置<p>自定义账号名称</p>
 * @method string getAccountPassword() 获取<p>自定义账号密码</p>
 * @method void setAccountPassword(string $AccountPassword) 设置<p>自定义账号密码</p>
 */
class CloneCustomAccountPasswordConfig extends AbstractModel
{
    /**
     * @var string <p>自定义账号名称</p>
     */
    public $AccountName;

    /**
     * @var string <p>自定义账号密码</p>
     */
    public $AccountPassword;

    /**
     * @param string $AccountName <p>自定义账号名称</p>
     * @param string $AccountPassword <p>自定义账号密码</p>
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
        if (array_key_exists("AccountName",$param) and $param["AccountName"] !== null) {
            $this->AccountName = $param["AccountName"];
        }

        if (array_key_exists("AccountPassword",$param) and $param["AccountPassword"] !== null) {
            $this->AccountPassword = $param["AccountPassword"];
        }
    }
}
