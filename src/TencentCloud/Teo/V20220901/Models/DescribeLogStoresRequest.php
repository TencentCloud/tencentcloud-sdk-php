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
 * DescribeLogStores请求参数结构体
 *
 * @method array getZoneIds() 获取<p>站点 ID 集合。最多传入 100 个站点 ID，若需查询腾讯云主账号下所有站点数据，请用 <code>["*"]</code> 代替，查询账号级别数据需具备本接口全部站点资源权限。</p>
 * @method void setZoneIds(array $ZoneIds) 设置<p>站点 ID 集合。最多传入 100 个站点 ID，若需查询腾讯云主账号下所有站点数据，请用 <code>["*"]</code> 代替，查询账号级别数据需具备本接口全部站点资源权限。</p>
 * @method array getFilters() 获取<p>过滤条件，Filters.Values 的上限为 20。详细的过滤条件如下：</p><ul><li>log-store-id：按日志库 ID 过滤；</li><li>area：按数据区域过滤，取值有： <ol>mainland：中国大陆;</ol><ol>overseas：全球（不含中国大陆）；</ol></li><li>log-type：按日志类型过滤，取值有： <ol>l7-access-logs：七层访问日志；</ol><ol>web-attack：托管规则日志。</ol></li></ul><p></p>
 * @method void setFilters(array $Filters) 设置<p>过滤条件，Filters.Values 的上限为 20。详细的过滤条件如下：</p><ul><li>log-store-id：按日志库 ID 过滤；</li><li>area：按数据区域过滤，取值有： <ol>mainland：中国大陆;</ol><ol>overseas：全球（不含中国大陆）；</ol></li><li>log-type：按日志类型过滤，取值有： <ol>l7-access-logs：七层访问日志；</ol><ol>web-attack：托管规则日志。</ol></li></ul><p></p>
 * @method integer getLimit() 获取<p>分页查询限制数目，默认值：20，最大值 100。</p>
 * @method void setLimit(integer $Limit) 设置<p>分页查询限制数目，默认值：20，最大值 100。</p>
 * @method integer getOffset() 获取<p>分页查询偏移量，默认为 0。</p>
 * @method void setOffset(integer $Offset) 设置<p>分页查询偏移量，默认为 0。</p>
 */
class DescribeLogStoresRequest extends AbstractModel
{
    /**
     * @var array <p>站点 ID 集合。最多传入 100 个站点 ID，若需查询腾讯云主账号下所有站点数据，请用 <code>["*"]</code> 代替，查询账号级别数据需具备本接口全部站点资源权限。</p>
     */
    public $ZoneIds;

    /**
     * @var array <p>过滤条件，Filters.Values 的上限为 20。详细的过滤条件如下：</p><ul><li>log-store-id：按日志库 ID 过滤；</li><li>area：按数据区域过滤，取值有： <ol>mainland：中国大陆;</ol><ol>overseas：全球（不含中国大陆）；</ol></li><li>log-type：按日志类型过滤，取值有： <ol>l7-access-logs：七层访问日志；</ol><ol>web-attack：托管规则日志。</ol></li></ul><p></p>
     */
    public $Filters;

    /**
     * @var integer <p>分页查询限制数目，默认值：20，最大值 100。</p>
     */
    public $Limit;

    /**
     * @var integer <p>分页查询偏移量，默认为 0。</p>
     */
    public $Offset;

    /**
     * @param array $ZoneIds <p>站点 ID 集合。最多传入 100 个站点 ID，若需查询腾讯云主账号下所有站点数据，请用 <code>["*"]</code> 代替，查询账号级别数据需具备本接口全部站点资源权限。</p>
     * @param array $Filters <p>过滤条件，Filters.Values 的上限为 20。详细的过滤条件如下：</p><ul><li>log-store-id：按日志库 ID 过滤；</li><li>area：按数据区域过滤，取值有： <ol>mainland：中国大陆;</ol><ol>overseas：全球（不含中国大陆）；</ol></li><li>log-type：按日志类型过滤，取值有： <ol>l7-access-logs：七层访问日志；</ol><ol>web-attack：托管规则日志。</ol></li></ul><p></p>
     * @param integer $Limit <p>分页查询限制数目，默认值：20，最大值 100。</p>
     * @param integer $Offset <p>分页查询偏移量，默认为 0。</p>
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
        if (array_key_exists("ZoneIds",$param) and $param["ZoneIds"] !== null) {
            $this->ZoneIds = $param["ZoneIds"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new AdvancedFilter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }
    }
}
