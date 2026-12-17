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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeCloudNativeAPIGatewayLLMModelPriceList请求参数结构体
 *
 * @method string getGatewayId() 获取<p>网关实例Id</p>
 * @method void setGatewayId(string $GatewayId) 设置<p>网关实例Id</p>
 * @method array getFilters() 获取过滤条件，Name支持Provider、PriceType、PriceUnit、CustomProviderName、CustomProviderId、SceneType；SceneType仅作分类，不改变价格唯一身份。
 * @method void setFilters(array $Filters) 设置过滤条件，Name支持Provider、PriceType、PriceUnit、CustomProviderName、CustomProviderId、SceneType；SceneType仅作分类，不改变价格唯一身份。
 * @method string getKeyword() 获取<p>模型服务/模型供应商 关键字模糊查询</p>
 * @method void setKeyword(string $Keyword) 设置<p>模型服务/模型供应商 关键字模糊查询</p>
 * @method integer getLimit() 获取<p>分页查询限制</p>
 * @method void setLimit(integer $Limit) 设置<p>分页查询限制</p>
 * @method integer getOffset() 获取<p>分页查询偏移量</p>
 * @method void setOffset(integer $Offset) 设置<p>分页查询偏移量</p>
 * @method boolean getOnlyApplicableOfficialPrice() 获取是否仅返回可应用官方价的单价。可选且不设置默认值；显式传入优先于旧拼写OnlyAppliableOfficialPrice，包括false。
 * @method void setOnlyApplicableOfficialPrice(boolean $OnlyApplicableOfficialPrice) 设置是否仅返回可应用官方价的单价。可选且不设置默认值；显式传入优先于旧拼写OnlyAppliableOfficialPrice，包括false。
 */
class DescribeCloudNativeAPIGatewayLLMModelPriceListRequest extends AbstractModel
{
    /**
     * @var string <p>网关实例Id</p>
     */
    public $GatewayId;

    /**
     * @var array 过滤条件，Name支持Provider、PriceType、PriceUnit、CustomProviderName、CustomProviderId、SceneType；SceneType仅作分类，不改变价格唯一身份。
     */
    public $Filters;

    /**
     * @var string <p>模型服务/模型供应商 关键字模糊查询</p>
     */
    public $Keyword;

    /**
     * @var integer <p>分页查询限制</p>
     */
    public $Limit;

    /**
     * @var integer <p>分页查询偏移量</p>
     */
    public $Offset;

    /**
     * @var boolean 是否仅返回可应用官方价的单价。可选且不设置默认值；显式传入优先于旧拼写OnlyAppliableOfficialPrice，包括false。
     */
    public $OnlyApplicableOfficialPrice;

    /**
     * @param string $GatewayId <p>网关实例Id</p>
     * @param array $Filters 过滤条件，Name支持Provider、PriceType、PriceUnit、CustomProviderName、CustomProviderId、SceneType；SceneType仅作分类，不改变价格唯一身份。
     * @param string $Keyword <p>模型服务/模型供应商 关键字模糊查询</p>
     * @param integer $Limit <p>分页查询限制</p>
     * @param integer $Offset <p>分页查询偏移量</p>
     * @param boolean $OnlyApplicableOfficialPrice 是否仅返回可应用官方价的单价。可选且不设置默认值；显式传入优先于旧拼写OnlyAppliableOfficialPrice，包括false。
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
        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("Keyword",$param) and $param["Keyword"] !== null) {
            $this->Keyword = $param["Keyword"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("OnlyApplicableOfficialPrice",$param) and $param["OnlyApplicableOfficialPrice"] !== null) {
            $this->OnlyApplicableOfficialPrice = $param["OnlyApplicableOfficialPrice"];
        }
    }
}
