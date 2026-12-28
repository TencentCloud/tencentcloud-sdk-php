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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeInferenceServiceInstances请求参数结构体
 *
 * @method string getZoneId() 获取<p>站点 ID。</p>
 * @method void setZoneId(string $ZoneId) 设置<p>站点 ID。</p>
 * @method string getServiceId() 获取<p>推理服务 ID。</p>
 * @method void setServiceId(string $ServiceId) 设置<p>推理服务 ID。</p>
 * @method array getFilters() 获取<p>过滤条件，多个条件为且关系，Filters.Values 的上限为 20。不填写该参数时，返回当前推理服务下符合其他查询条件的所有实例。</p><p>入参限制：<br>Filter.Name：过滤条件名称。当前支持以下取值：</p><ul><li>Status：按状态过滤。</li></ul>
 * @method void setFilters(array $Filters) 设置<p>过滤条件，多个条件为且关系，Filters.Values 的上限为 20。不填写该参数时，返回当前推理服务下符合其他查询条件的所有实例。</p><p>入参限制：<br>Filter.Name：过滤条件名称。当前支持以下取值：</p><ul><li>Status：按状态过滤。</li></ul>
 * @method string getSortBy() 获取<p>排序字段。</p><p>枚举值：</p><ul><li>CreateTime： 实例创建时间。</li></ul><p>默认值：CreateTime</p>
 * @method void setSortBy(string $SortBy) 设置<p>排序字段。</p><p>枚举值：</p><ul><li>CreateTime： 实例创建时间。</li></ul><p>默认值：CreateTime</p>
 * @method string getSortOrder() 获取<p>排序方式。</p><p>枚举值：</p><ul><li>Asc： 升序方式；</li><li>Desc： 降序方式。</li></ul><p>默认值：Desc。</p>
 * @method void setSortOrder(string $SortOrder) 设置<p>排序方式。</p><p>枚举值：</p><ul><li>Asc： 升序方式；</li><li>Desc： 降序方式。</li></ul><p>默认值：Desc。</p>
 * @method integer getOffset() 获取<p>分页查询偏移量。</p><p>默认值：0。</p>
 * @method void setOffset(integer $Offset) 设置<p>分页查询偏移量。</p><p>默认值：0。</p>
 * @method integer getLimit() 获取<p>分页查询限制数目。</p><p>默认值：20。</p><p>最大值：1000。</p>
 * @method void setLimit(integer $Limit) 设置<p>分页查询限制数目。</p><p>默认值：20。</p><p>最大值：1000。</p>
 */
class DescribeInferenceServiceInstancesRequest extends AbstractModel
{
    /**
     * @var string <p>站点 ID。</p>
     */
    public $ZoneId;

    /**
     * @var string <p>推理服务 ID。</p>
     */
    public $ServiceId;

    /**
     * @var array <p>过滤条件，多个条件为且关系，Filters.Values 的上限为 20。不填写该参数时，返回当前推理服务下符合其他查询条件的所有实例。</p><p>入参限制：<br>Filter.Name：过滤条件名称。当前支持以下取值：</p><ul><li>Status：按状态过滤。</li></ul>
     */
    public $Filters;

    /**
     * @var string <p>排序字段。</p><p>枚举值：</p><ul><li>CreateTime： 实例创建时间。</li></ul><p>默认值：CreateTime</p>
     */
    public $SortBy;

    /**
     * @var string <p>排序方式。</p><p>枚举值：</p><ul><li>Asc： 升序方式；</li><li>Desc： 降序方式。</li></ul><p>默认值：Desc。</p>
     */
    public $SortOrder;

    /**
     * @var integer <p>分页查询偏移量。</p><p>默认值：0。</p>
     */
    public $Offset;

    /**
     * @var integer <p>分页查询限制数目。</p><p>默认值：20。</p><p>最大值：1000。</p>
     */
    public $Limit;

    /**
     * @param string $ZoneId <p>站点 ID。</p>
     * @param string $ServiceId <p>推理服务 ID。</p>
     * @param array $Filters <p>过滤条件，多个条件为且关系，Filters.Values 的上限为 20。不填写该参数时，返回当前推理服务下符合其他查询条件的所有实例。</p><p>入参限制：<br>Filter.Name：过滤条件名称。当前支持以下取值：</p><ul><li>Status：按状态过滤。</li></ul>
     * @param string $SortBy <p>排序字段。</p><p>枚举值：</p><ul><li>CreateTime： 实例创建时间。</li></ul><p>默认值：CreateTime</p>
     * @param string $SortOrder <p>排序方式。</p><p>枚举值：</p><ul><li>Asc： 升序方式；</li><li>Desc： 降序方式。</li></ul><p>默认值：Desc。</p>
     * @param integer $Offset <p>分页查询偏移量。</p><p>默认值：0。</p>
     * @param integer $Limit <p>分页查询限制数目。</p><p>默认值：20。</p><p>最大值：1000。</p>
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

        if (array_key_exists("ServiceId",$param) and $param["ServiceId"] !== null) {
            $this->ServiceId = $param["ServiceId"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("SortBy",$param) and $param["SortBy"] !== null) {
            $this->SortBy = $param["SortBy"];
        }

        if (array_key_exists("SortOrder",$param) and $param["SortOrder"] !== null) {
            $this->SortOrder = $param["SortOrder"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
