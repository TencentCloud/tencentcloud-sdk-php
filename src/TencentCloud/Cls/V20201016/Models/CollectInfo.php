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
namespace TencentCloud\Cls\V20201016\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 采集配置信息
 *
 * @method integer getType() 获取采集类型，必填。同一采集配置中每种类型最多出现一次。0：Pod 元数据；1：Pod Label；2：节点元数据；3：指定 Node Label。2 和 3 仅适用于容器标准输出（container_stdout）和容器文件（container_file）采集，不支持主机文件（host_file）采集。
 * @method void setType(integer $Type) 设置采集类型，必填。同一采集配置中每种类型最多出现一次。0：Pod 元数据；1：Pod Label；2：节点元数据；3：指定 Node Label。2 和 3 仅适用于容器标准输出（container_stdout）和容器文件（container_file）采集，不支持主机文件（host_file）采集。
 * @method array getCollectConfigs() 获取该类型要采集的配置项，同一类型中的 Name 不可重复。
- Type=0：指定 Pod 元数据，列表不能为空。
- Type=1：空列表表示选择所有 Pod Label；按名称指定时最多 10 个。
- Type=2：选择 1～3 项节点元数据。
- Type=3：指定 1～30 个 Node Label Key，不支持以空列表表示选择全部。
 * @method void setCollectConfigs(array $CollectConfigs) 设置该类型要采集的配置项，同一类型中的 Name 不可重复。
- Type=0：指定 Pod 元数据，列表不能为空。
- Type=1：空列表表示选择所有 Pod Label；按名称指定时最多 10 个。
- Type=2：选择 1～3 项节点元数据。
- Type=3：指定 1～30 个 Node Label Key，不支持以空列表表示选择全部。
 */
class CollectInfo extends AbstractModel
{
    /**
     * @var integer 采集类型，必填。同一采集配置中每种类型最多出现一次。0：Pod 元数据；1：Pod Label；2：节点元数据；3：指定 Node Label。2 和 3 仅适用于容器标准输出（container_stdout）和容器文件（container_file）采集，不支持主机文件（host_file）采集。
     */
    public $Type;

    /**
     * @var array 该类型要采集的配置项，同一类型中的 Name 不可重复。
- Type=0：指定 Pod 元数据，列表不能为空。
- Type=1：空列表表示选择所有 Pod Label；按名称指定时最多 10 个。
- Type=2：选择 1～3 项节点元数据。
- Type=3：指定 1～30 个 Node Label Key，不支持以空列表表示选择全部。
     */
    public $CollectConfigs;

    /**
     * @param integer $Type 采集类型，必填。同一采集配置中每种类型最多出现一次。0：Pod 元数据；1：Pod Label；2：节点元数据；3：指定 Node Label。2 和 3 仅适用于容器标准输出（container_stdout）和容器文件（container_file）采集，不支持主机文件（host_file）采集。
     * @param array $CollectConfigs 该类型要采集的配置项，同一类型中的 Name 不可重复。
- Type=0：指定 Pod 元数据，列表不能为空。
- Type=1：空列表表示选择所有 Pod Label；按名称指定时最多 10 个。
- Type=2：选择 1～3 项节点元数据。
- Type=3：指定 1～30 个 Node Label Key，不支持以空列表表示选择全部。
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("CollectConfigs",$param) and $param["CollectConfigs"] !== null) {
            $this->CollectConfigs = [];
            foreach ($param["CollectConfigs"] as $key => $value){
                $obj = new CollectConfig();
                $obj->deserialize($value);
                array_push($this->CollectConfigs, $obj);
            }
        }
    }
}
