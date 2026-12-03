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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeCrossAccountTopics请求参数结构体
 *
 * @method UserLogConfig getConfig() 获取跨账号 CLS 拉取公共配置
 * @method void setConfig(UserLogConfig $Config) 设置跨账号 CLS 拉取公共配置
 * @method array getFilters() 获取过滤条件，支持 topicName/logsetName/topicId/logsetId/tagKey 等
 * @method void setFilters(array $Filters) 设置过滤条件，支持 topicName/logsetName/topicId/logsetId/tagKey 等
 * @method integer getOffset() 获取分页的偏移量，默认值为 0
 * @method void setOffset(integer $Offset) 设置分页的偏移量，默认值为 0
 * @method integer getLimit() 获取分页单页限制数目，默认值为 20，最大值 100
 * @method void setLimit(integer $Limit) 设置分页单页限制数目，默认值为 20，最大值 100
 * @method integer getPreciseSearch() 获取控制 Filters 相关字段是否精确匹配
 * @method void setPreciseSearch(integer $PreciseSearch) 设置控制 Filters 相关字段是否精确匹配
 * @method integer getBizType() 获取主题类型，0:日志主题（默认），1:指标主题
 * @method void setBizType(integer $BizType) 设置主题类型，0:日志主题（默认），1:指标主题
 */
class DescribeCrossAccountTopicsRequest extends AbstractModel
{
    /**
     * @var UserLogConfig 跨账号 CLS 拉取公共配置
     */
    public $Config;

    /**
     * @var array 过滤条件，支持 topicName/logsetName/topicId/logsetId/tagKey 等
     */
    public $Filters;

    /**
     * @var integer 分页的偏移量，默认值为 0
     */
    public $Offset;

    /**
     * @var integer 分页单页限制数目，默认值为 20，最大值 100
     */
    public $Limit;

    /**
     * @var integer 控制 Filters 相关字段是否精确匹配
     */
    public $PreciseSearch;

    /**
     * @var integer 主题类型，0:日志主题（默认），1:指标主题
     */
    public $BizType;

    /**
     * @param UserLogConfig $Config 跨账号 CLS 拉取公共配置
     * @param array $Filters 过滤条件，支持 topicName/logsetName/topicId/logsetId/tagKey 等
     * @param integer $Offset 分页的偏移量，默认值为 0
     * @param integer $Limit 分页单页限制数目，默认值为 20，最大值 100
     * @param integer $PreciseSearch 控制 Filters 相关字段是否精确匹配
     * @param integer $BizType 主题类型，0:日志主题（默认），1:指标主题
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
        if (array_key_exists("Config",$param) and $param["Config"] !== null) {
            $this->Config = new UserLogConfig();
            $this->Config->deserialize($param["Config"]);
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new ClsFilter();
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

        if (array_key_exists("PreciseSearch",$param) and $param["PreciseSearch"] !== null) {
            $this->PreciseSearch = $param["PreciseSearch"];
        }

        if (array_key_exists("BizType",$param) and $param["BizType"] !== null) {
            $this->BizType = $param["BizType"];
        }
    }
}
