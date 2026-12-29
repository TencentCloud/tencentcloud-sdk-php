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
namespace TencentCloud\Vod\V20180717\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeCDNUsageData请求参数结构体
 *
 * @method string getStartTime() 获取<p>起始日期，使用 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式</a>。</p>
 * @method void setStartTime(string $StartTime) 设置<p>起始日期，使用 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式</a>。</p>
 * @method string getEndTime() 获取<p>结束日期，需大于开始日期，使用 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式</a>。</p>
 * @method void setEndTime(string $EndTime) 设置<p>结束日期，需大于开始日期，使用 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式</a>。</p>
 * @method string getDataType() 获取<p>CDN 统计数据类型，有效值：</p><li>Flux：流量，单位为 byte。</li><li>Bandwidth：带宽，单位为 bps。</li>
 * @method void setDataType(string $DataType) 设置<p>CDN 统计数据类型，有效值：</p><li>Flux：流量，单位为 byte。</li><li>Bandwidth：带宽，单位为 bps。</li>
 * @method integer getSubAppId() 获取<p><b>点播<a href="/document/product/266/14574">应用</a> ID。从2023年12月25日起开通点播的客户，如访问点播应用中的资源（无论是默认应用还是新创建的应用），必须将该字段填写为应用 ID。</b></p>
 * @method void setSubAppId(integer $SubAppId) 设置<p><b>点播<a href="/document/product/266/14574">应用</a> ID。从2023年12月25日起开通点播的客户，如访问点播应用中的资源（无论是默认应用还是新创建的应用），必须将该字段填写为应用 ID。</b></p>
 * @method integer getDataInterval() 获取<p>用量数据的时间粒度，单位：分钟，取值有：</p><li>5：5 分钟粒度，返回指定查询时间内5分钟粒度的明细数据。</li><li>60：小时粒度，返回指定查询时间内1小时粒度的数据。</li><li>1440：天粒度，返回指定查询时间内1天粒度的数据。</li>默认值为1440，返回天粒度的数据。
 * @method void setDataInterval(integer $DataInterval) 设置<p>用量数据的时间粒度，单位：分钟，取值有：</p><li>5：5 分钟粒度，返回指定查询时间内5分钟粒度的明细数据。</li><li>60：小时粒度，返回指定查询时间内1小时粒度的数据。</li><li>1440：天粒度，返回指定查询时间内1天粒度的数据。</li>默认值为1440，返回天粒度的数据。
 * @method array getDomainNames() 获取<p>域名列表。一次最多查询20个域名的用量数据。可以指定多个域名，查询这些域名叠加的用量数据。默认返回所有域名叠加的用量数据。</p>
 * @method void setDomainNames(array $DomainNames) 设置<p>域名列表。一次最多查询20个域名的用量数据。可以指定多个域名，查询这些域名叠加的用量数据。默认返回所有域名叠加的用量数据。</p>
 * @method array getSubAppIds() 获取<p>点播子应用ID列表。</p>
 * @method void setSubAppIds(array $SubAppIds) 设置<p>点播子应用ID列表。</p>
 */
class DescribeCDNUsageDataRequest extends AbstractModel
{
    /**
     * @var string <p>起始日期，使用 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式</a>。</p>
     */
    public $StartTime;

    /**
     * @var string <p>结束日期，需大于开始日期，使用 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式</a>。</p>
     */
    public $EndTime;

    /**
     * @var string <p>CDN 统计数据类型，有效值：</p><li>Flux：流量，单位为 byte。</li><li>Bandwidth：带宽，单位为 bps。</li>
     */
    public $DataType;

    /**
     * @var integer <p><b>点播<a href="/document/product/266/14574">应用</a> ID。从2023年12月25日起开通点播的客户，如访问点播应用中的资源（无论是默认应用还是新创建的应用），必须将该字段填写为应用 ID。</b></p>
     */
    public $SubAppId;

    /**
     * @var integer <p>用量数据的时间粒度，单位：分钟，取值有：</p><li>5：5 分钟粒度，返回指定查询时间内5分钟粒度的明细数据。</li><li>60：小时粒度，返回指定查询时间内1小时粒度的数据。</li><li>1440：天粒度，返回指定查询时间内1天粒度的数据。</li>默认值为1440，返回天粒度的数据。
     */
    public $DataInterval;

    /**
     * @var array <p>域名列表。一次最多查询20个域名的用量数据。可以指定多个域名，查询这些域名叠加的用量数据。默认返回所有域名叠加的用量数据。</p>
     */
    public $DomainNames;

    /**
     * @var array <p>点播子应用ID列表。</p>
     */
    public $SubAppIds;

    /**
     * @param string $StartTime <p>起始日期，使用 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式</a>。</p>
     * @param string $EndTime <p>结束日期，需大于开始日期，使用 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式</a>。</p>
     * @param string $DataType <p>CDN 统计数据类型，有效值：</p><li>Flux：流量，单位为 byte。</li><li>Bandwidth：带宽，单位为 bps。</li>
     * @param integer $SubAppId <p><b>点播<a href="/document/product/266/14574">应用</a> ID。从2023年12月25日起开通点播的客户，如访问点播应用中的资源（无论是默认应用还是新创建的应用），必须将该字段填写为应用 ID。</b></p>
     * @param integer $DataInterval <p>用量数据的时间粒度，单位：分钟，取值有：</p><li>5：5 分钟粒度，返回指定查询时间内5分钟粒度的明细数据。</li><li>60：小时粒度，返回指定查询时间内1小时粒度的数据。</li><li>1440：天粒度，返回指定查询时间内1天粒度的数据。</li>默认值为1440，返回天粒度的数据。
     * @param array $DomainNames <p>域名列表。一次最多查询20个域名的用量数据。可以指定多个域名，查询这些域名叠加的用量数据。默认返回所有域名叠加的用量数据。</p>
     * @param array $SubAppIds <p>点播子应用ID列表。</p>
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
        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("DataType",$param) and $param["DataType"] !== null) {
            $this->DataType = $param["DataType"];
        }

        if (array_key_exists("SubAppId",$param) and $param["SubAppId"] !== null) {
            $this->SubAppId = $param["SubAppId"];
        }

        if (array_key_exists("DataInterval",$param) and $param["DataInterval"] !== null) {
            $this->DataInterval = $param["DataInterval"];
        }

        if (array_key_exists("DomainNames",$param) and $param["DomainNames"] !== null) {
            $this->DomainNames = $param["DomainNames"];
        }

        if (array_key_exists("SubAppIds",$param) and $param["SubAppIds"] !== null) {
            $this->SubAppIds = $param["SubAppIds"];
        }
    }
}
