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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 平台请求中间件环境变量的保存项
 *
 * @method string getKey() 获取<p>变量名，1–63 位字母、数字、下划线，且不能以数字开头。</p>
 * @method void setKey(string $Key) 设置<p>变量名，1–63 位字母、数字、下划线，且不能以数字开头。</p>
 * @method string getValue() 获取<p>变量值。明文必填且非空；加密变量新建时必填，更新时可省略或留空以沿用原密文。单个值最多 5 KB（UTF-8 字节）。</p>
 * @method void setValue(string $Value) 设置<p>变量值。明文必填且非空；加密变量新建时必填，更新时可省略或留空以沿用原密文。单个值最多 5 KB（UTF-8 字节）。</p>
 * @method boolean getIsSecret() 获取<p>是否加密存储。创建后不可修改，需删除后按新类型重建。</p>
 * @method void setIsSecret(boolean $IsSecret) 设置<p>是否加密存储。创建后不可修改，需删除后按新类型重建。</p>
 * @method string getSourceKey() 获取<p>加密变量改名时填原来的变量名，用于沿用原密文。</p>
 * @method void setSourceKey(string $SourceKey) 设置<p>加密变量改名时填原来的变量名，用于沿用原密文。</p>
 */
class PlatformMiddlewareEnvItem extends AbstractModel
{
    /**
     * @var string <p>变量名，1–63 位字母、数字、下划线，且不能以数字开头。</p>
     */
    public $Key;

    /**
     * @var string <p>变量值。明文必填且非空；加密变量新建时必填，更新时可省略或留空以沿用原密文。单个值最多 5 KB（UTF-8 字节）。</p>
     */
    public $Value;

    /**
     * @var boolean <p>是否加密存储。创建后不可修改，需删除后按新类型重建。</p>
     */
    public $IsSecret;

    /**
     * @var string <p>加密变量改名时填原来的变量名，用于沿用原密文。</p>
     */
    public $SourceKey;

    /**
     * @param string $Key <p>变量名，1–63 位字母、数字、下划线，且不能以数字开头。</p>
     * @param string $Value <p>变量值。明文必填且非空；加密变量新建时必填，更新时可省略或留空以沿用原密文。单个值最多 5 KB（UTF-8 字节）。</p>
     * @param boolean $IsSecret <p>是否加密存储。创建后不可修改，需删除后按新类型重建。</p>
     * @param string $SourceKey <p>加密变量改名时填原来的变量名，用于沿用原密文。</p>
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
        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }

        if (array_key_exists("IsSecret",$param) and $param["IsSecret"] !== null) {
            $this->IsSecret = $param["IsSecret"];
        }

        if (array_key_exists("SourceKey",$param) and $param["SourceKey"] !== null) {
            $this->SourceKey = $param["SourceKey"];
        }
    }
}
