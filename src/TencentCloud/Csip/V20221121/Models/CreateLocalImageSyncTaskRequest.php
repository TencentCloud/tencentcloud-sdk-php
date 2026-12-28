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
 * CreateLocalImageSyncTask请求参数结构体
 *
 * @method array getMemberId() 获取<p>集团账号的成员id</p>
 * @method void setMemberId(array $MemberId) 设置<p>集团账号的成员id</p>
 * @method string getSyncMode() 获取<p>同步模式</p><p>枚举值：</p><ul><li>CLUSTER： 按集群同步</li><li>ALL： 全量同步</li></ul>
 * @method void setSyncMode(string $SyncMode) 设置<p>同步模式</p><p>枚举值：</p><ul><li>CLUSTER： 按集群同步</li><li>ALL： 全量同步</li></ul>
 * @method array getClusterCaMd5() 获取<p>需要同步的集群CaMd5</p>
 * @method void setClusterCaMd5(array $ClusterCaMd5) 设置<p>需要同步的集群CaMd5</p>
 * @method array getExcludeClusterCaMd5() 获取<p>排除同步的集群CaMd5</p>
 * @method void setExcludeClusterCaMd5(array $ExcludeClusterCaMd5) 设置<p>排除同步的集群CaMd5</p>
 * @method Filter getFilter() 获取<p>筛选项</p>
 * @method void setFilter(Filter $Filter) 设置<p>筛选项</p>
 */
class CreateLocalImageSyncTaskRequest extends AbstractModel
{
    /**
     * @var array <p>集团账号的成员id</p>
     */
    public $MemberId;

    /**
     * @var string <p>同步模式</p><p>枚举值：</p><ul><li>CLUSTER： 按集群同步</li><li>ALL： 全量同步</li></ul>
     */
    public $SyncMode;

    /**
     * @var array <p>需要同步的集群CaMd5</p>
     */
    public $ClusterCaMd5;

    /**
     * @var array <p>排除同步的集群CaMd5</p>
     */
    public $ExcludeClusterCaMd5;

    /**
     * @var Filter <p>筛选项</p>
     */
    public $Filter;

    /**
     * @param array $MemberId <p>集团账号的成员id</p>
     * @param string $SyncMode <p>同步模式</p><p>枚举值：</p><ul><li>CLUSTER： 按集群同步</li><li>ALL： 全量同步</li></ul>
     * @param array $ClusterCaMd5 <p>需要同步的集群CaMd5</p>
     * @param array $ExcludeClusterCaMd5 <p>排除同步的集群CaMd5</p>
     * @param Filter $Filter <p>筛选项</p>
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

        if (array_key_exists("SyncMode",$param) and $param["SyncMode"] !== null) {
            $this->SyncMode = $param["SyncMode"];
        }

        if (array_key_exists("ClusterCaMd5",$param) and $param["ClusterCaMd5"] !== null) {
            $this->ClusterCaMd5 = $param["ClusterCaMd5"];
        }

        if (array_key_exists("ExcludeClusterCaMd5",$param) and $param["ExcludeClusterCaMd5"] !== null) {
            $this->ExcludeClusterCaMd5 = $param["ExcludeClusterCaMd5"];
        }

        if (array_key_exists("Filter",$param) and $param["Filter"] !== null) {
            $this->Filter = new Filter();
            $this->Filter->deserialize($param["Filter"]);
        }
    }
}
