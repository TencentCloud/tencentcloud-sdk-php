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
 * DescribeKVNamespaces请求参数结构体
 *
 * @method string getZoneId() 获取<p>站点 ID，须显式指定，至少包含一个非空白字符</p>
 * @method void setZoneId(string $ZoneId) 设置<p>站点 ID，须显式指定，至少包含一个非空白字符</p>
 * @method string getNamespaceId() 获取<p>精确筛选命名空间 ID，至少包含一个非空白字符</p>
 * @method void setNamespaceId(string $NamespaceId) 设置<p>精确筛选命名空间 ID，至少包含一个非空白字符</p>
 * @method string getName() 获取<p>按名称精确相等过滤，不支持 LIKE 模糊匹配。限 1–63 个 ASCII 字母、数字、下划线或短横线</p>
 * @method void setName(string $Name) 设置<p>按名称精确相等过滤，不支持 LIKE 模糊匹配。限 1–63 个 ASCII 字母、数字、下划线或短横线</p>
 * @method integer getOffset() 获取<p>从第几行开始返回（从 0 计，不是页码）。仅接受非负安全整数，默认 0</p>
 * @method void setOffset(integer $Offset) 设置<p>从第几行开始返回（从 0 计，不是页码）。仅接受非负安全整数，默认 0</p>
 * @method integer getLimit() 获取<p>每页最多返回的行数，取值为 1–100 的整数，默认 20</p>
 * @method void setLimit(integer $Limit) 设置<p>每页最多返回的行数，取值为 1–100 的整数，默认 20</p>
 */
class DescribeKVNamespacesRequest extends AbstractModel
{
    /**
     * @var string <p>站点 ID，须显式指定，至少包含一个非空白字符</p>
     */
    public $ZoneId;

    /**
     * @var string <p>精确筛选命名空间 ID，至少包含一个非空白字符</p>
     */
    public $NamespaceId;

    /**
     * @var string <p>按名称精确相等过滤，不支持 LIKE 模糊匹配。限 1–63 个 ASCII 字母、数字、下划线或短横线</p>
     */
    public $Name;

    /**
     * @var integer <p>从第几行开始返回（从 0 计，不是页码）。仅接受非负安全整数，默认 0</p>
     */
    public $Offset;

    /**
     * @var integer <p>每页最多返回的行数，取值为 1–100 的整数，默认 20</p>
     */
    public $Limit;

    /**
     * @param string $ZoneId <p>站点 ID，须显式指定，至少包含一个非空白字符</p>
     * @param string $NamespaceId <p>精确筛选命名空间 ID，至少包含一个非空白字符</p>
     * @param string $Name <p>按名称精确相等过滤，不支持 LIKE 模糊匹配。限 1–63 个 ASCII 字母、数字、下划线或短横线</p>
     * @param integer $Offset <p>从第几行开始返回（从 0 计，不是页码）。仅接受非负安全整数，默认 0</p>
     * @param integer $Limit <p>每页最多返回的行数，取值为 1–100 的整数，默认 20</p>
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
