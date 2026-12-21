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
 * DescribePreCacheImageList请求参数结构体
 *
 * @method array getFilters() 获取<p>查询过滤条件。支持 pre-cache-image-id、image、image-digest、image-registry-type、status 和 source-type。</p><p>入参限制：最多传入 10 项。仅普通镜像支持 pre-cache-image-repository-id，镜像卷不支持该条件。</p><p>不同条件之间为“且”，同一条件的多个取值之间为“或”。image 按前缀匹配，不传 status 时返回所有状态。</p>
 * @method void setFilters(array $Filters) 设置<p>查询过滤条件。支持 pre-cache-image-id、image、image-digest、image-registry-type、status 和 source-type。</p><p>入参限制：最多传入 10 项。仅普通镜像支持 pre-cache-image-repository-id，镜像卷不支持该条件。</p><p>不同条件之间为“且”，同一条件的多个取值之间为“或”。image 按前缀匹配，不传 status 时返回所有状态。</p>
 * @method integer getMaxResults() 获取<p>返回数据列数</p><p>取值范围：[1, 100]</p><p>默认值：20</p>
 * @method void setMaxResults(integer $MaxResults) 设置<p>返回数据列数</p><p>取值范围：[1, 100]</p><p>默认值：20</p>
 * @method string getNextToken() 获取<p>NextToken是每个页面唯一的分页令牌。使用返回的令牌再次调用以检索下一页。需要保持所有其他参数不变。</p>
 * @method void setNextToken(string $NextToken) 设置<p>NextToken是每个页面唯一的分页令牌。使用返回的令牌再次调用以检索下一页。需要保持所有其他参数不变。</p>
 * @method boolean getNeedTotalCount() 获取<p>默认 false；仅控制是否返回精确总数</p>
 * @method void setNeedTotalCount(boolean $NeedTotalCount) 设置<p>默认 false；仅控制是否返回精确总数</p>
 * @method integer getLimit() 获取<p>返回数量</p><p>取值范围：[1, 100]</p><p>默认值：20</p>
 * @method void setLimit(integer $Limit) 设置<p>返回数量</p><p>取值范围：[1, 100]</p><p>默认值：20</p>
 * @method integer getOffset() 获取<p>普通分页的起始偏移量</p><p>默认值：0</p><p>取值为非负整数，查询镜像卷时最大为 20000。与 Limit 配合使用，不能与 MaxResults 或 NextToken 同时使用。</p>
 * @method void setOffset(integer $Offset) 设置<p>普通分页的起始偏移量</p><p>默认值：0</p><p>取值为非负整数，查询镜像卷时最大为 20000。与 Limit 配合使用，不能与 MaxResults 或 NextToken 同时使用。</p>
 * @method string getPreCacheType() 获取<p>预热资源类型</p><p>枚举值：</p><ul><li>image： 普通镜像</li><li>image_volume： 镜像卷</li></ul><p>默认值：image</p><p>查询镜像卷时请指定 image_volume。一次仅查询一种资源。</p>
 * @method void setPreCacheType(string $PreCacheType) 设置<p>预热资源类型</p><p>枚举值：</p><ul><li>image： 普通镜像</li><li>image_volume： 镜像卷</li></ul><p>默认值：image</p><p>查询镜像卷时请指定 image_volume。一次仅查询一种资源。</p>
 */
class DescribePreCacheImageListRequest extends AbstractModel
{
    /**
     * @var array <p>查询过滤条件。支持 pre-cache-image-id、image、image-digest、image-registry-type、status 和 source-type。</p><p>入参限制：最多传入 10 项。仅普通镜像支持 pre-cache-image-repository-id，镜像卷不支持该条件。</p><p>不同条件之间为“且”，同一条件的多个取值之间为“或”。image 按前缀匹配，不传 status 时返回所有状态。</p>
     */
    public $Filters;

    /**
     * @var integer <p>返回数据列数</p><p>取值范围：[1, 100]</p><p>默认值：20</p>
     */
    public $MaxResults;

    /**
     * @var string <p>NextToken是每个页面唯一的分页令牌。使用返回的令牌再次调用以检索下一页。需要保持所有其他参数不变。</p>
     */
    public $NextToken;

    /**
     * @var boolean <p>默认 false；仅控制是否返回精确总数</p>
     */
    public $NeedTotalCount;

    /**
     * @var integer <p>返回数量</p><p>取值范围：[1, 100]</p><p>默认值：20</p>
     */
    public $Limit;

    /**
     * @var integer <p>普通分页的起始偏移量</p><p>默认值：0</p><p>取值为非负整数，查询镜像卷时最大为 20000。与 Limit 配合使用，不能与 MaxResults 或 NextToken 同时使用。</p>
     */
    public $Offset;

    /**
     * @var string <p>预热资源类型</p><p>枚举值：</p><ul><li>image： 普通镜像</li><li>image_volume： 镜像卷</li></ul><p>默认值：image</p><p>查询镜像卷时请指定 image_volume。一次仅查询一种资源。</p>
     */
    public $PreCacheType;

    /**
     * @param array $Filters <p>查询过滤条件。支持 pre-cache-image-id、image、image-digest、image-registry-type、status 和 source-type。</p><p>入参限制：最多传入 10 项。仅普通镜像支持 pre-cache-image-repository-id，镜像卷不支持该条件。</p><p>不同条件之间为“且”，同一条件的多个取值之间为“或”。image 按前缀匹配，不传 status 时返回所有状态。</p>
     * @param integer $MaxResults <p>返回数据列数</p><p>取值范围：[1, 100]</p><p>默认值：20</p>
     * @param string $NextToken <p>NextToken是每个页面唯一的分页令牌。使用返回的令牌再次调用以检索下一页。需要保持所有其他参数不变。</p>
     * @param boolean $NeedTotalCount <p>默认 false；仅控制是否返回精确总数</p>
     * @param integer $Limit <p>返回数量</p><p>取值范围：[1, 100]</p><p>默认值：20</p>
     * @param integer $Offset <p>普通分页的起始偏移量</p><p>默认值：0</p><p>取值为非负整数，查询镜像卷时最大为 20000。与 Limit 配合使用，不能与 MaxResults 或 NextToken 同时使用。</p>
     * @param string $PreCacheType <p>预热资源类型</p><p>枚举值：</p><ul><li>image： 普通镜像</li><li>image_volume： 镜像卷</li></ul><p>默认值：image</p><p>查询镜像卷时请指定 image_volume。一次仅查询一种资源。</p>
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
        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("MaxResults",$param) and $param["MaxResults"] !== null) {
            $this->MaxResults = $param["MaxResults"];
        }

        if (array_key_exists("NextToken",$param) and $param["NextToken"] !== null) {
            $this->NextToken = $param["NextToken"];
        }

        if (array_key_exists("NeedTotalCount",$param) and $param["NeedTotalCount"] !== null) {
            $this->NeedTotalCount = $param["NeedTotalCount"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("PreCacheType",$param) and $param["PreCacheType"] !== null) {
            $this->PreCacheType = $param["PreCacheType"];
        }
    }
}
