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
namespace TencentCloud\Waf\V20180125\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 自定义拦截页面的自定义头部信息
 *
 * @method string getKey() 获取自定义头部Key信息
 * @method void setKey(string $Key) 设置自定义头部Key信息
 * @method string getValue() 获取自定义头部Value信息
 * @method void setValue(string $Value) 设置自定义头部Value信息
 * @method string getType() 获取自定义头部类型：default: 内置; custom: 自定义
 * @method void setType(string $Type) 设置自定义头部类型：default: 内置; custom: 自定义
 */
class CustomHeader extends AbstractModel
{
    /**
     * @var string 自定义头部Key信息
     */
    public $Key;

    /**
     * @var string 自定义头部Value信息
     */
    public $Value;

    /**
     * @var string 自定义头部类型：default: 内置; custom: 自定义
     */
    public $Type;

    /**
     * @param string $Key 自定义头部Key信息
     * @param string $Value 自定义头部Value信息
     * @param string $Type 自定义头部类型：default: 内置; custom: 自定义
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

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }
    }
}
