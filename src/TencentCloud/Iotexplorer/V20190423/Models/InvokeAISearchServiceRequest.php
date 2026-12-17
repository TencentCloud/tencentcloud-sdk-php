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
namespace TencentCloud\Iotexplorer\V20190423\Models;
use TencentCloud\Common\AbstractModel;

/**
 * InvokeAISearchService请求参数结构体
 *
 * @method string getProductId() 获取<p>产品ID</p>
 * @method void setProductId(string $ProductId) 设置<p>产品ID</p>
 * @method string getDeviceName() 获取<p>设备名称</p>
 * @method void setDeviceName(string $DeviceName) 设置<p>设备名称</p>
 * @method string getQuery() 获取<p>用户输入的自然语言检索文本</p>
 * @method void setQuery(string $Query) 设置<p>用户输入的自然语言检索文本</p>
 * @method boolean getEnableSummary() 获取<p>是否需要返回搜索结果的总结文本</p><p>枚举值：</p><ul><li>true： 返回搜索结果总结（默认）</li><li>false： 不返回搜索结果总结</li></ul><p>默认值：true</p><p>开启该功能会略微增大响应时延</p>
 * @method void setEnableSummary(boolean $EnableSummary) 设置<p>是否需要返回搜索结果的总结文本</p><p>枚举值：</p><ul><li>true： 返回搜索结果总结（默认）</li><li>false： 不返回搜索结果总结</li></ul><p>默认值：true</p><p>开启该功能会略微增大响应时延</p>
 * @method string getSummaryLang() 获取<p>搜索结果总结的语言类型</p><p>枚举值：</p><ul><li>zh-CN： 简体中文</li><li>en-US： 英语</li><li>id-ID： 印度尼西亚语</li><li>th-TH： 泰语</li></ul>
 * @method void setSummaryLang(string $SummaryLang) 设置<p>搜索结果总结的语言类型</p><p>枚举值：</p><ul><li>zh-CN： 简体中文</li><li>en-US： 英语</li><li>id-ID： 印度尼西亚语</li><li>th-TH： 泰语</li></ul>
 * @method integer getSearchMode() 获取<p>搜索模式</p><p>枚举值：</p><ul><li>1： 高级搜索（默认）</li><li>2： 快速搜索（响应速度更快，但精度低于高级搜索）</li></ul><p>默认值：1</p>
 * @method void setSearchMode(integer $SearchMode) 设置<p>搜索模式</p><p>枚举值：</p><ul><li>1： 高级搜索（默认）</li><li>2： 快速搜索（响应速度更快，但精度低于高级搜索）</li></ul><p>默认值：1</p>
 * @method string getTimeZone() 获取<p>时区</p><p>参数格式：填写符合 IANA 标准的时区，例如：Asia/Shanghai、Asia/Bangkok</p><p>默认值：Asia/Shanghai</p>
 * @method void setTimeZone(string $TimeZone) 设置<p>时区</p><p>参数格式：填写符合 IANA 标准的时区，例如：Asia/Shanghai、Asia/Bangkok</p><p>默认值：Asia/Shanghai</p>
 * @method integer getStartTimeMs() 获取<p>搜索范围的开始时间 UNIX 时间戳</p><p>单位：毫秒</p>
 * @method void setStartTimeMs(integer $StartTimeMs) 设置<p>搜索范围的开始时间 UNIX 时间戳</p><p>单位：毫秒</p>
 * @method integer getEndTimeMs() 获取<p>搜索范围的结束时间 UNIX 时间戳</p><p>单位：毫秒</p>
 * @method void setEndTimeMs(integer $EndTimeMs) 设置<p>搜索范围的结束时间 UNIX 时间戳</p><p>单位：毫秒</p>
 * @method string getOrder() 获取<p>搜索结果的排序方式</p><p>枚举值：</p><ul><li>CORRELATION： 按相关性（默认）</li><li>TIME_ASC： 按时间升序</li><li>TIME_DESC： 按时间降序</li></ul><p>默认值：CORRELATION</p>
 * @method void setOrder(string $Order) 设置<p>搜索结果的排序方式</p><p>枚举值：</p><ul><li>CORRELATION： 按相关性（默认）</li><li>TIME_ASC： 按时间升序</li><li>TIME_DESC： 按时间降序</li></ul><p>默认值：CORRELATION</p>
 * @method integer getLimit() 获取<p>最终输出的结果条数</p><p>非语义类型的检索意图（例如仅时间条件的 Query “昨天的视频”），最多返回 1000 条；语义类型的检索意图，最多返回 100 条。设置 Limit 不影响搜索结果总结中体现的实际检索到的结果数。</p>
 * @method void setLimit(integer $Limit) 设置<p>最终输出的结果条数</p><p>非语义类型的检索意图（例如仅时间条件的 Query “昨天的视频”），最多返回 1000 条；语义类型的检索意图，最多返回 100 条。设置 Limit 不影响搜索结果总结中体现的实际检索到的结果数。</p>
 * @method boolean getWithTaskInfo() 获取<p>是否输出原始任务信息</p>
 * @method void setWithTaskInfo(boolean $WithTaskInfo) 设置<p>是否输出原始任务信息</p>
 * @method integer getChannelId() 获取<p>通道ID</p>
 * @method void setChannelId(integer $ChannelId) 设置<p>通道ID</p>
 * @method float getVectorSearchRadius() 获取<p>向量搜索的相似度搜索半径</p><p>此参数已废弃</p>
 * @method void setVectorSearchRadius(float $VectorSearchRadius) 设置<p>向量搜索的相似度搜索半径</p><p>此参数已废弃</p>
 * @method integer getVectorSearchTopK() 获取<p>指定向量搜索最相似的 Top K</p><p>此参数已废弃</p>
 * @method void setVectorSearchTopK(integer $VectorSearchTopK) 设置<p>指定向量搜索最相似的 Top K</p><p>此参数已废弃</p>
 */
class InvokeAISearchServiceRequest extends AbstractModel
{
    /**
     * @var string <p>产品ID</p>
     */
    public $ProductId;

    /**
     * @var string <p>设备名称</p>
     */
    public $DeviceName;

    /**
     * @var string <p>用户输入的自然语言检索文本</p>
     */
    public $Query;

    /**
     * @var boolean <p>是否需要返回搜索结果的总结文本</p><p>枚举值：</p><ul><li>true： 返回搜索结果总结（默认）</li><li>false： 不返回搜索结果总结</li></ul><p>默认值：true</p><p>开启该功能会略微增大响应时延</p>
     */
    public $EnableSummary;

    /**
     * @var string <p>搜索结果总结的语言类型</p><p>枚举值：</p><ul><li>zh-CN： 简体中文</li><li>en-US： 英语</li><li>id-ID： 印度尼西亚语</li><li>th-TH： 泰语</li></ul>
     */
    public $SummaryLang;

    /**
     * @var integer <p>搜索模式</p><p>枚举值：</p><ul><li>1： 高级搜索（默认）</li><li>2： 快速搜索（响应速度更快，但精度低于高级搜索）</li></ul><p>默认值：1</p>
     */
    public $SearchMode;

    /**
     * @var string <p>时区</p><p>参数格式：填写符合 IANA 标准的时区，例如：Asia/Shanghai、Asia/Bangkok</p><p>默认值：Asia/Shanghai</p>
     */
    public $TimeZone;

    /**
     * @var integer <p>搜索范围的开始时间 UNIX 时间戳</p><p>单位：毫秒</p>
     */
    public $StartTimeMs;

    /**
     * @var integer <p>搜索范围的结束时间 UNIX 时间戳</p><p>单位：毫秒</p>
     */
    public $EndTimeMs;

    /**
     * @var string <p>搜索结果的排序方式</p><p>枚举值：</p><ul><li>CORRELATION： 按相关性（默认）</li><li>TIME_ASC： 按时间升序</li><li>TIME_DESC： 按时间降序</li></ul><p>默认值：CORRELATION</p>
     */
    public $Order;

    /**
     * @var integer <p>最终输出的结果条数</p><p>非语义类型的检索意图（例如仅时间条件的 Query “昨天的视频”），最多返回 1000 条；语义类型的检索意图，最多返回 100 条。设置 Limit 不影响搜索结果总结中体现的实际检索到的结果数。</p>
     */
    public $Limit;

    /**
     * @var boolean <p>是否输出原始任务信息</p>
     */
    public $WithTaskInfo;

    /**
     * @var integer <p>通道ID</p>
     */
    public $ChannelId;

    /**
     * @var float <p>向量搜索的相似度搜索半径</p><p>此参数已废弃</p>
     */
    public $VectorSearchRadius;

    /**
     * @var integer <p>指定向量搜索最相似的 Top K</p><p>此参数已废弃</p>
     */
    public $VectorSearchTopK;

    /**
     * @param string $ProductId <p>产品ID</p>
     * @param string $DeviceName <p>设备名称</p>
     * @param string $Query <p>用户输入的自然语言检索文本</p>
     * @param boolean $EnableSummary <p>是否需要返回搜索结果的总结文本</p><p>枚举值：</p><ul><li>true： 返回搜索结果总结（默认）</li><li>false： 不返回搜索结果总结</li></ul><p>默认值：true</p><p>开启该功能会略微增大响应时延</p>
     * @param string $SummaryLang <p>搜索结果总结的语言类型</p><p>枚举值：</p><ul><li>zh-CN： 简体中文</li><li>en-US： 英语</li><li>id-ID： 印度尼西亚语</li><li>th-TH： 泰语</li></ul>
     * @param integer $SearchMode <p>搜索模式</p><p>枚举值：</p><ul><li>1： 高级搜索（默认）</li><li>2： 快速搜索（响应速度更快，但精度低于高级搜索）</li></ul><p>默认值：1</p>
     * @param string $TimeZone <p>时区</p><p>参数格式：填写符合 IANA 标准的时区，例如：Asia/Shanghai、Asia/Bangkok</p><p>默认值：Asia/Shanghai</p>
     * @param integer $StartTimeMs <p>搜索范围的开始时间 UNIX 时间戳</p><p>单位：毫秒</p>
     * @param integer $EndTimeMs <p>搜索范围的结束时间 UNIX 时间戳</p><p>单位：毫秒</p>
     * @param string $Order <p>搜索结果的排序方式</p><p>枚举值：</p><ul><li>CORRELATION： 按相关性（默认）</li><li>TIME_ASC： 按时间升序</li><li>TIME_DESC： 按时间降序</li></ul><p>默认值：CORRELATION</p>
     * @param integer $Limit <p>最终输出的结果条数</p><p>非语义类型的检索意图（例如仅时间条件的 Query “昨天的视频”），最多返回 1000 条；语义类型的检索意图，最多返回 100 条。设置 Limit 不影响搜索结果总结中体现的实际检索到的结果数。</p>
     * @param boolean $WithTaskInfo <p>是否输出原始任务信息</p>
     * @param integer $ChannelId <p>通道ID</p>
     * @param float $VectorSearchRadius <p>向量搜索的相似度搜索半径</p><p>此参数已废弃</p>
     * @param integer $VectorSearchTopK <p>指定向量搜索最相似的 Top K</p><p>此参数已废弃</p>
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
        if (array_key_exists("ProductId",$param) and $param["ProductId"] !== null) {
            $this->ProductId = $param["ProductId"];
        }

        if (array_key_exists("DeviceName",$param) and $param["DeviceName"] !== null) {
            $this->DeviceName = $param["DeviceName"];
        }

        if (array_key_exists("Query",$param) and $param["Query"] !== null) {
            $this->Query = $param["Query"];
        }

        if (array_key_exists("EnableSummary",$param) and $param["EnableSummary"] !== null) {
            $this->EnableSummary = $param["EnableSummary"];
        }

        if (array_key_exists("SummaryLang",$param) and $param["SummaryLang"] !== null) {
            $this->SummaryLang = $param["SummaryLang"];
        }

        if (array_key_exists("SearchMode",$param) and $param["SearchMode"] !== null) {
            $this->SearchMode = $param["SearchMode"];
        }

        if (array_key_exists("TimeZone",$param) and $param["TimeZone"] !== null) {
            $this->TimeZone = $param["TimeZone"];
        }

        if (array_key_exists("StartTimeMs",$param) and $param["StartTimeMs"] !== null) {
            $this->StartTimeMs = $param["StartTimeMs"];
        }

        if (array_key_exists("EndTimeMs",$param) and $param["EndTimeMs"] !== null) {
            $this->EndTimeMs = $param["EndTimeMs"];
        }

        if (array_key_exists("Order",$param) and $param["Order"] !== null) {
            $this->Order = $param["Order"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("WithTaskInfo",$param) and $param["WithTaskInfo"] !== null) {
            $this->WithTaskInfo = $param["WithTaskInfo"];
        }

        if (array_key_exists("ChannelId",$param) and $param["ChannelId"] !== null) {
            $this->ChannelId = $param["ChannelId"];
        }

        if (array_key_exists("VectorSearchRadius",$param) and $param["VectorSearchRadius"] !== null) {
            $this->VectorSearchRadius = $param["VectorSearchRadius"];
        }

        if (array_key_exists("VectorSearchTopK",$param) and $param["VectorSearchTopK"] !== null) {
            $this->VectorSearchTopK = $param["VectorSearchTopK"];
        }
    }
}
