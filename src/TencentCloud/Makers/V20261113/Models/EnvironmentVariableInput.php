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
 * 环境专属环境变量
 *
 * @method integer getId() 获取<p>环境变量 ID。仅 ModifyEnvironment 使用：传入已有变量的 ID 表示按 ID 修改该变量（可改 Key）；CreateEnvironment 忽略此字段</p>
 * @method void setId(integer $Id) 设置<p>环境变量 ID。仅 ModifyEnvironment 使用：传入已有变量的 ID 表示按 ID 修改该变量（可改 Key）；CreateEnvironment 忽略此字段</p>
 * @method string getKey() 获取<p>变量名，最长 255 个字符，同一请求内不可重复</p>
 * @method void setKey(string $Key) 设置<p>变量名，最长 255 个字符，同一请求内不可重复</p>
 * @method string getValue() 获取<p>变量值，最长 1000 个字符</p>
 * @method void setValue(string $Value) 设置<p>变量值，最长 1000 个字符</p>
 * @method string getComment() 获取<p>备注，最长 255 个字符</p>
 * @method void setComment(string $Comment) 设置<p>备注，最长 255 个字符</p>
 */
class EnvironmentVariableInput extends AbstractModel
{
    /**
     * @var integer <p>环境变量 ID。仅 ModifyEnvironment 使用：传入已有变量的 ID 表示按 ID 修改该变量（可改 Key）；CreateEnvironment 忽略此字段</p>
     */
    public $Id;

    /**
     * @var string <p>变量名，最长 255 个字符，同一请求内不可重复</p>
     */
    public $Key;

    /**
     * @var string <p>变量值，最长 1000 个字符</p>
     */
    public $Value;

    /**
     * @var string <p>备注，最长 255 个字符</p>
     */
    public $Comment;

    /**
     * @param integer $Id <p>环境变量 ID。仅 ModifyEnvironment 使用：传入已有变量的 ID 表示按 ID 修改该变量（可改 Key）；CreateEnvironment 忽略此字段</p>
     * @param string $Key <p>变量名，最长 255 个字符，同一请求内不可重复</p>
     * @param string $Value <p>变量值，最长 1000 个字符</p>
     * @param string $Comment <p>备注，最长 255 个字符</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }

        if (array_key_exists("Comment",$param) and $param["Comment"] !== null) {
            $this->Comment = $param["Comment"];
        }
    }
}
