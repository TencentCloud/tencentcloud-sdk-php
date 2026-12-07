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
namespace TencentCloud\Clb\V20180317\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Key信息
 *
 * @method string getType() 获取<p>凭证类型</p><p>枚举值：</p><ul><li>Current： 当前凭证</li><li>Previous： 旧凭证，还在保留期内</li></ul>
 * @method void setType(string $Type) 设置<p>凭证类型</p><p>枚举值：</p><ul><li>Current： 当前凭证</li><li>Previous： 旧凭证，还在保留期内</li></ul>
 * @method string getKey() 获取<p>凭证明文</p>
 * @method void setKey(string $Key) 设置<p>凭证明文</p>
 * @method string getExpireTime() 获取<p>Type 为 Current 时为空；Type 为 Previous 为旧凭证失效时间</p>
 * @method void setExpireTime(string $ExpireTime) 设置<p>Type 为 Current 时为空；Type 为 Previous 为旧凭证失效时间</p>
 */
class Credential extends AbstractModel
{
    /**
     * @var string <p>凭证类型</p><p>枚举值：</p><ul><li>Current： 当前凭证</li><li>Previous： 旧凭证，还在保留期内</li></ul>
     */
    public $Type;

    /**
     * @var string <p>凭证明文</p>
     */
    public $Key;

    /**
     * @var string <p>Type 为 Current 时为空；Type 为 Previous 为旧凭证失效时间</p>
     */
    public $ExpireTime;

    /**
     * @param string $Type <p>凭证类型</p><p>枚举值：</p><ul><li>Current： 当前凭证</li><li>Previous： 旧凭证，还在保留期内</li></ul>
     * @param string $Key <p>凭证明文</p>
     * @param string $ExpireTime <p>Type 为 Current 时为空；Type 为 Previous 为旧凭证失效时间</p>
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("ExpireTime",$param) and $param["ExpireTime"] !== null) {
            $this->ExpireTime = $param["ExpireTime"];
        }
    }
}
