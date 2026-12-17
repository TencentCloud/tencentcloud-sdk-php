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
 * DescribeKVKeys请求参数结构体
 *
 * @method string getZoneId() 获取<p>站点 ID，须显式指定，至少包含一个非空白字符</p>
 * @method void setZoneId(string $ZoneId) 设置<p>站点 ID，须显式指定，至少包含一个非空白字符</p>
 * @method string getNamespaceId() 获取<p>该站点下的 KV 命名空间 ID，至少包含一个非空白字符</p>
 * @method void setNamespaceId(string $NamespaceId) 设置<p>该站点下的 KV 命名空间 ID，至少包含一个非空白字符</p>
 * @method string getPrefix() 获取<p>按键前缀过滤，不过滤时省略。提供时为 1–512 字节 UTF-8 文本，保留空格，不允许 C0/C1 控制字符（含 DEL）或未配对的 UTF-16 代理项</p>
 * @method void setPrefix(string $Prefix) 设置<p>按键前缀过滤，不过滤时省略。提供时为 1–512 字节 UTF-8 文本，保留空格，不允许 C0/C1 控制字符（含 DEL）或未配对的 UTF-16 代理项</p>
 * @method string getCursor() 获取<p>不透明分页游标，1–4096 字节 UTF-8 文本，不允许未配对的 UTF-16 代理项。首页省略；后续页原样传入上页非空的 NextCursor，不要传空字符串</p>
 * @method void setCursor(string $Cursor) 设置<p>不透明分页游标，1–4096 字节 UTF-8 文本，不允许未配对的 UTF-16 代理项。首页省略；后续页原样传入上页非空的 NextCursor，不要传空字符串</p>
 * @method integer getLimit() 获取<p>每页最多返回的键数；省略时为 20；范围 1–1000</p>
 * @method void setLimit(integer $Limit) 设置<p>每页最多返回的键数；省略时为 20；范围 1–1000</p>
 */
class DescribeKVKeysRequest extends AbstractModel
{
    /**
     * @var string <p>站点 ID，须显式指定，至少包含一个非空白字符</p>
     */
    public $ZoneId;

    /**
     * @var string <p>该站点下的 KV 命名空间 ID，至少包含一个非空白字符</p>
     */
    public $NamespaceId;

    /**
     * @var string <p>按键前缀过滤，不过滤时省略。提供时为 1–512 字节 UTF-8 文本，保留空格，不允许 C0/C1 控制字符（含 DEL）或未配对的 UTF-16 代理项</p>
     */
    public $Prefix;

    /**
     * @var string <p>不透明分页游标，1–4096 字节 UTF-8 文本，不允许未配对的 UTF-16 代理项。首页省略；后续页原样传入上页非空的 NextCursor，不要传空字符串</p>
     */
    public $Cursor;

    /**
     * @var integer <p>每页最多返回的键数；省略时为 20；范围 1–1000</p>
     */
    public $Limit;

    /**
     * @param string $ZoneId <p>站点 ID，须显式指定，至少包含一个非空白字符</p>
     * @param string $NamespaceId <p>该站点下的 KV 命名空间 ID，至少包含一个非空白字符</p>
     * @param string $Prefix <p>按键前缀过滤，不过滤时省略。提供时为 1–512 字节 UTF-8 文本，保留空格，不允许 C0/C1 控制字符（含 DEL）或未配对的 UTF-16 代理项</p>
     * @param string $Cursor <p>不透明分页游标，1–4096 字节 UTF-8 文本，不允许未配对的 UTF-16 代理项。首页省略；后续页原样传入上页非空的 NextCursor，不要传空字符串</p>
     * @param integer $Limit <p>每页最多返回的键数；省略时为 20；范围 1–1000</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("NamespaceId",$param) and $param["NamespaceId"] !== null) {
            $this->NamespaceId = $param["NamespaceId"];
        }

        if (array_key_exists("Prefix",$param) and $param["Prefix"] !== null) {
            $this->Prefix = $param["Prefix"];
        }

        if (array_key_exists("Cursor",$param) and $param["Cursor"] !== null) {
            $this->Cursor = $param["Cursor"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
