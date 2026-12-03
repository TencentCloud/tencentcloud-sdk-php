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
 * DescribeVolumeTemplateList请求参数结构体
 *
 * @method array getVolumeTemplateIds() 获取<p>VolumeTemplate ID 精确过滤列表，单次最多 100 个，格式为 volt-xxxxxxxx</p>
 * @method void setVolumeTemplateIds(array $VolumeTemplateIds) 设置<p>VolumeTemplate ID 精确过滤列表，单次最多 100 个，格式为 volt-xxxxxxxx</p>
 * @method array getVolumeTemplateNames() 获取<p>VolumeTemplate 名称精确过滤列表</p>
 * @method void setVolumeTemplateNames(array $VolumeTemplateNames) 设置<p>VolumeTemplate 名称精确过滤列表</p>
 * @method array getFilters() 获取<p>通用过滤条件；不同 Filter 之间为 AND，同一 Filter 的 Values 之间为 OR</p>
 * @method void setFilters(array $Filters) 设置<p>通用过滤条件；不同 Filter 之间为 AND，同一 Filter 的 Values 之间为 OR</p>
 * @method integer getOffset() 获取<p>分页偏移量，从 0 开始，默认值为 0</p>
 * @method void setOffset(integer $Offset) 设置<p>分页偏移量，从 0 开始，默认值为 0</p>
 * @method integer getLimit() 获取<p>单次返回数量，默认值为 20，最大值为 100</p>
 * @method void setLimit(integer $Limit) 设置<p>单次返回数量，默认值为 20，最大值为 100</p>
 */
class DescribeVolumeTemplateListRequest extends AbstractModel
{
    /**
     * @var array <p>VolumeTemplate ID 精确过滤列表，单次最多 100 个，格式为 volt-xxxxxxxx</p>
     */
    public $VolumeTemplateIds;

    /**
     * @var array <p>VolumeTemplate 名称精确过滤列表</p>
     */
    public $VolumeTemplateNames;

    /**
     * @var array <p>通用过滤条件；不同 Filter 之间为 AND，同一 Filter 的 Values 之间为 OR</p>
     */
    public $Filters;

    /**
     * @var integer <p>分页偏移量，从 0 开始，默认值为 0</p>
     */
    public $Offset;

    /**
     * @var integer <p>单次返回数量，默认值为 20，最大值为 100</p>
     */
    public $Limit;

    /**
     * @param array $VolumeTemplateIds <p>VolumeTemplate ID 精确过滤列表，单次最多 100 个，格式为 volt-xxxxxxxx</p>
     * @param array $VolumeTemplateNames <p>VolumeTemplate 名称精确过滤列表</p>
     * @param array $Filters <p>通用过滤条件；不同 Filter 之间为 AND，同一 Filter 的 Values 之间为 OR</p>
     * @param integer $Offset <p>分页偏移量，从 0 开始，默认值为 0</p>
     * @param integer $Limit <p>单次返回数量，默认值为 20，最大值为 100</p>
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
        if (array_key_exists("VolumeTemplateIds",$param) and $param["VolumeTemplateIds"] !== null) {
            $this->VolumeTemplateIds = $param["VolumeTemplateIds"];
        }

        if (array_key_exists("VolumeTemplateNames",$param) and $param["VolumeTemplateNames"] !== null) {
            $this->VolumeTemplateNames = $param["VolumeTemplateNames"];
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
