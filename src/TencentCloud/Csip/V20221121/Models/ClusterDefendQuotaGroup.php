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
 * 集群防护额度分组。组内账号共用同一主机旗舰版授权池与同一容器防护核数池。
 *
 * @method array getAppIDList() 获取本组账号 AppID 列表，为请求账号中属于本组的账号。最多与请求账号数相同，不重复，顺序与请求一致。
 * @method void setAppIDList(array $AppIDList) 设置本组账号 AppID 列表，为请求账号中属于本组的账号。最多与请求账号数相同，不重复，顺序与请求一致。
 * @method ClusterDefendQuotaPool getHostLicense() 获取主机旗舰版授权额度池。
 * @method void setHostLicense(ClusterDefendQuotaPool $HostLicense) 设置主机旗舰版授权额度池。
 * @method ClusterDefendQuotaPool getContainerCore() 获取容器防护核数额度池。
 * @method void setContainerCore(ClusterDefendQuotaPool $ContainerCore) 设置容器防护核数额度池。
 */
class ClusterDefendQuotaGroup extends AbstractModel
{
    /**
     * @var array 本组账号 AppID 列表，为请求账号中属于本组的账号。最多与请求账号数相同，不重复，顺序与请求一致。
     */
    public $AppIDList;

    /**
     * @var ClusterDefendQuotaPool 主机旗舰版授权额度池。
     */
    public $HostLicense;

    /**
     * @var ClusterDefendQuotaPool 容器防护核数额度池。
     */
    public $ContainerCore;

    /**
     * @param array $AppIDList 本组账号 AppID 列表，为请求账号中属于本组的账号。最多与请求账号数相同，不重复，顺序与请求一致。
     * @param ClusterDefendQuotaPool $HostLicense 主机旗舰版授权额度池。
     * @param ClusterDefendQuotaPool $ContainerCore 容器防护核数额度池。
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
        if (array_key_exists("AppIDList",$param) and $param["AppIDList"] !== null) {
            $this->AppIDList = $param["AppIDList"];
        }

        if (array_key_exists("HostLicense",$param) and $param["HostLicense"] !== null) {
            $this->HostLicense = new ClusterDefendQuotaPool();
            $this->HostLicense->deserialize($param["HostLicense"]);
        }

        if (array_key_exists("ContainerCore",$param) and $param["ContainerCore"] !== null) {
            $this->ContainerCore = new ClusterDefendQuotaPool();
            $this->ContainerCore->deserialize($param["ContainerCore"]);
        }
    }
}
