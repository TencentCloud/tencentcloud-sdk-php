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
namespace TencentCloud\Ags\V20250920\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeVolumeList请求参数结构体
 *
 * @method array getVolumeIds() 获取<p>数据卷 ID 精确过滤列表。</p><p>参数格式：数据卷 ID 以 vol- 开头，请使用创建或查询接口返回的完整 ID。</p><p>入参限制：最多 100 个 ID，单个 ID 最长 64 个字符。</p><p>VolumeIds 非空时优先按 ID 查询，VolumeNames 不参与过滤；Filters 仍然生效。</p>
 * @method void setVolumeIds(array $VolumeIds) 设置<p>数据卷 ID 精确过滤列表。</p><p>参数格式：数据卷 ID 以 vol- 开头，请使用创建或查询接口返回的完整 ID。</p><p>入参限制：最多 100 个 ID，单个 ID 最长 64 个字符。</p><p>VolumeIds 非空时优先按 ID 查询，VolumeNames 不参与过滤；Filters 仍然生效。</p>
 * @method array getVolumeNames() 获取<p>数据卷名称精确过滤列表，名称在当前账号内解析。</p><p>入参限制：最多 100 个名称，单个名称最长 128 个字符。</p><p>仅在 VolumeIds 为空时按名称查询；Filters 仍然生效。</p>
 * @method void setVolumeNames(array $VolumeNames) 设置<p>数据卷名称精确过滤列表，名称在当前账号内解析。</p><p>入参限制：最多 100 个名称，单个名称最长 128 个字符。</p><p>仅在 VolumeIds 为空时按名称查询；Filters 仍然生效。</p>
 * @method array getFilters() 获取<p>数据卷过滤条件。支持 volume-name（数据卷名称）、status（状态）、volume-template-id（来源存储模板 ID）、tag-key（标签键）、tag-value（标签值）及 tag:标签键（指定标签键的值）。</p><p>入参限制：最多 10 个过滤条件；每个条件的 Name 最长 64 个字符，Values 为 1～10 项，单项最长 256 个字符。status 支持 CREATING、ACTIVE、DELETING、DELETED、FAILED。</p><p>不同过滤名称之间为 AND；同名过滤条件的 Values 合并去重，值之间为 OR。标签过滤对独立数据卷使用自身标签，对模板派生数据卷使用模板标签。</p>
 * @method void setFilters(array $Filters) 设置<p>数据卷过滤条件。支持 volume-name（数据卷名称）、status（状态）、volume-template-id（来源存储模板 ID）、tag-key（标签键）、tag-value（标签值）及 tag:标签键（指定标签键的值）。</p><p>入参限制：最多 10 个过滤条件；每个条件的 Name 最长 64 个字符，Values 为 1～10 项，单项最长 256 个字符。status 支持 CREATING、ACTIVE、DELETING、DELETED、FAILED。</p><p>不同过滤名称之间为 AND；同名过滤条件的 Values 合并去重，值之间为 OR。标签过滤对独立数据卷使用自身标签，对模板派生数据卷使用模板标签。</p>
 * @method integer getOffset() 获取<p>分页偏移量，从 0 开始。</p><p>默认值：0</p><p>取值须为非负整数。</p>
 * @method void setOffset(integer $Offset) 设置<p>分页偏移量，从 0 开始。</p><p>默认值：0</p><p>取值须为非负整数。</p>
 * @method integer getLimit() 获取<p>单次返回的数据卷数量上限。</p><p>取值范围：[1, 100]</p><p>默认值：20</p><p>未传入或传入 0 时按默认值 20 处理。</p>
 * @method void setLimit(integer $Limit) 设置<p>单次返回的数据卷数量上限。</p><p>取值范围：[1, 100]</p><p>默认值：20</p><p>未传入或传入 0 时按默认值 20 处理。</p>
 */
class DescribeVolumeListRequest extends AbstractModel
{
    /**
     * @var array <p>数据卷 ID 精确过滤列表。</p><p>参数格式：数据卷 ID 以 vol- 开头，请使用创建或查询接口返回的完整 ID。</p><p>入参限制：最多 100 个 ID，单个 ID 最长 64 个字符。</p><p>VolumeIds 非空时优先按 ID 查询，VolumeNames 不参与过滤；Filters 仍然生效。</p>
     */
    public $VolumeIds;

    /**
     * @var array <p>数据卷名称精确过滤列表，名称在当前账号内解析。</p><p>入参限制：最多 100 个名称，单个名称最长 128 个字符。</p><p>仅在 VolumeIds 为空时按名称查询；Filters 仍然生效。</p>
     */
    public $VolumeNames;

    /**
     * @var array <p>数据卷过滤条件。支持 volume-name（数据卷名称）、status（状态）、volume-template-id（来源存储模板 ID）、tag-key（标签键）、tag-value（标签值）及 tag:标签键（指定标签键的值）。</p><p>入参限制：最多 10 个过滤条件；每个条件的 Name 最长 64 个字符，Values 为 1～10 项，单项最长 256 个字符。status 支持 CREATING、ACTIVE、DELETING、DELETED、FAILED。</p><p>不同过滤名称之间为 AND；同名过滤条件的 Values 合并去重，值之间为 OR。标签过滤对独立数据卷使用自身标签，对模板派生数据卷使用模板标签。</p>
     */
    public $Filters;

    /**
     * @var integer <p>分页偏移量，从 0 开始。</p><p>默认值：0</p><p>取值须为非负整数。</p>
     */
    public $Offset;

    /**
     * @var integer <p>单次返回的数据卷数量上限。</p><p>取值范围：[1, 100]</p><p>默认值：20</p><p>未传入或传入 0 时按默认值 20 处理。</p>
     */
    public $Limit;

    /**
     * @param array $VolumeIds <p>数据卷 ID 精确过滤列表。</p><p>参数格式：数据卷 ID 以 vol- 开头，请使用创建或查询接口返回的完整 ID。</p><p>入参限制：最多 100 个 ID，单个 ID 最长 64 个字符。</p><p>VolumeIds 非空时优先按 ID 查询，VolumeNames 不参与过滤；Filters 仍然生效。</p>
     * @param array $VolumeNames <p>数据卷名称精确过滤列表，名称在当前账号内解析。</p><p>入参限制：最多 100 个名称，单个名称最长 128 个字符。</p><p>仅在 VolumeIds 为空时按名称查询；Filters 仍然生效。</p>
     * @param array $Filters <p>数据卷过滤条件。支持 volume-name（数据卷名称）、status（状态）、volume-template-id（来源存储模板 ID）、tag-key（标签键）、tag-value（标签值）及 tag:标签键（指定标签键的值）。</p><p>入参限制：最多 10 个过滤条件；每个条件的 Name 最长 64 个字符，Values 为 1～10 项，单项最长 256 个字符。status 支持 CREATING、ACTIVE、DELETING、DELETED、FAILED。</p><p>不同过滤名称之间为 AND；同名过滤条件的 Values 合并去重，值之间为 OR。标签过滤对独立数据卷使用自身标签，对模板派生数据卷使用模板标签。</p>
     * @param integer $Offset <p>分页偏移量，从 0 开始。</p><p>默认值：0</p><p>取值须为非负整数。</p>
     * @param integer $Limit <p>单次返回的数据卷数量上限。</p><p>取值范围：[1, 100]</p><p>默认值：20</p><p>未传入或传入 0 时按默认值 20 处理。</p>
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
        if (array_key_exists("VolumeIds",$param) and $param["VolumeIds"] !== null) {
            $this->VolumeIds = $param["VolumeIds"];
        }

        if (array_key_exists("VolumeNames",$param) and $param["VolumeNames"] !== null) {
            $this->VolumeNames = $param["VolumeNames"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
