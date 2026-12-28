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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeHostImageList请求参数结构体
 *
 * @method array getMemberId() 获取<p>集团账号的成员id</p>
 * @method void setMemberId(array $MemberId) 设置<p>集团账号的成员id</p>
 * @method string getClusterCaMD5() 获取<p>集群 CA 证书 MD5（32 位十六进制）。为空表示查全量镜像（不富化风险信息）；不为空时按集群过滤并富化扫描状态+漏洞/木马/敏感信息计数+扫描时间。入参限制：长度必须等于 32 个字符</p>
 * @method void setClusterCaMD5(string $ClusterCaMD5) 设置<p>集群 CA 证书 MD5（32 位十六进制）。为空表示查全量镜像（不富化风险信息）；不为空时按集群过滤并富化扫描状态+漏洞/木马/敏感信息计数+扫描时间。入参限制：长度必须等于 32 个字符</p>
 * @method Filter getFilter() 获取<p>通用 ListFilter 结构（含 Filters 数组 + ListFindOption 分页）。支持的过滤字段：Host / ImageId / ImageName / HasRunningContainer。排序字段：CreateTime / ContainerCount / HostCount / ImageName，默认 id</p>
 * @method void setFilter(Filter $Filter) 设置<p>通用 ListFilter 结构（含 Filters 数组 + ListFindOption 分页）。支持的过滤字段：Host / ImageId / ImageName / HasRunningContainer。排序字段：CreateTime / ContainerCount / HostCount / ImageName，默认 id</p>
 */
class DescribeHostImageListRequest extends AbstractModel
{
    /**
     * @var array <p>集团账号的成员id</p>
     */
    public $MemberId;

    /**
     * @var string <p>集群 CA 证书 MD5（32 位十六进制）。为空表示查全量镜像（不富化风险信息）；不为空时按集群过滤并富化扫描状态+漏洞/木马/敏感信息计数+扫描时间。入参限制：长度必须等于 32 个字符</p>
     */
    public $ClusterCaMD5;

    /**
     * @var Filter <p>通用 ListFilter 结构（含 Filters 数组 + ListFindOption 分页）。支持的过滤字段：Host / ImageId / ImageName / HasRunningContainer。排序字段：CreateTime / ContainerCount / HostCount / ImageName，默认 id</p>
     */
    public $Filter;

    /**
     * @param array $MemberId <p>集团账号的成员id</p>
     * @param string $ClusterCaMD5 <p>集群 CA 证书 MD5（32 位十六进制）。为空表示查全量镜像（不富化风险信息）；不为空时按集群过滤并富化扫描状态+漏洞/木马/敏感信息计数+扫描时间。入参限制：长度必须等于 32 个字符</p>
     * @param Filter $Filter <p>通用 ListFilter 结构（含 Filters 数组 + ListFindOption 分页）。支持的过滤字段：Host / ImageId / ImageName / HasRunningContainer。排序字段：CreateTime / ContainerCount / HostCount / ImageName，默认 id</p>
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
        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("ClusterCaMD5",$param) and $param["ClusterCaMD5"] !== null) {
            $this->ClusterCaMD5 = $param["ClusterCaMD5"];
        }

        if (array_key_exists("Filter",$param) and $param["Filter"] !== null) {
            $this->Filter = new Filter();
            $this->Filter->deserialize($param["Filter"]);
        }
    }
}
