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
namespace TencentCloud\Fwm\V20250611\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeAclTemplates返回参数结构体
 *
 * @method integer getTotalCount() 获取<p>总记录数</p>
 * @method void setTotalCount(integer $TotalCount) 设置<p>总记录数</p>
 * @method array getAclTemplates() 获取<p>共享地址模板列表</p>
 * @method void setAclTemplates(array $AclTemplates) 设置<p>共享地址模板列表</p>
 * @method array getNameList() 获取<p>模板名称列表</p>
 * @method void setNameList(array $NameList) 设置<p>模板名称列表</p>
 * @method integer getIpTemplateCount() 获取<p>ip模板个数</p>
 * @method void setIpTemplateCount(integer $IpTemplateCount) 设置<p>ip模板个数</p>
 * @method integer getDomainTemplateCount() 获取<p>域名模板个数</p>
 * @method void setDomainTemplateCount(integer $DomainTemplateCount) 设置<p>域名模板个数</p>
 * @method integer getPortTemplateCount() 获取<p>端口模板个数</p>
 * @method void setPortTemplateCount(integer $PortTemplateCount) 设置<p>端口模板个数</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeAclTemplatesResponse extends AbstractModel
{
    /**
     * @var integer <p>总记录数</p>
     */
    public $TotalCount;

    /**
     * @var array <p>共享地址模板列表</p>
     */
    public $AclTemplates;

    /**
     * @var array <p>模板名称列表</p>
     */
    public $NameList;

    /**
     * @var integer <p>ip模板个数</p>
     */
    public $IpTemplateCount;

    /**
     * @var integer <p>域名模板个数</p>
     */
    public $DomainTemplateCount;

    /**
     * @var integer <p>端口模板个数</p>
     */
    public $PortTemplateCount;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $TotalCount <p>总记录数</p>
     * @param array $AclTemplates <p>共享地址模板列表</p>
     * @param array $NameList <p>模板名称列表</p>
     * @param integer $IpTemplateCount <p>ip模板个数</p>
     * @param integer $DomainTemplateCount <p>域名模板个数</p>
     * @param integer $PortTemplateCount <p>端口模板个数</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("AclTemplates",$param) and $param["AclTemplates"] !== null) {
            $this->AclTemplates = [];
            foreach ($param["AclTemplates"] as $key => $value){
                $obj = new AclTemplateInfo();
                $obj->deserialize($value);
                array_push($this->AclTemplates, $obj);
            }
        }

        if (array_key_exists("NameList",$param) and $param["NameList"] !== null) {
            $this->NameList = $param["NameList"];
        }

        if (array_key_exists("IpTemplateCount",$param) and $param["IpTemplateCount"] !== null) {
            $this->IpTemplateCount = $param["IpTemplateCount"];
        }

        if (array_key_exists("DomainTemplateCount",$param) and $param["DomainTemplateCount"] !== null) {
            $this->DomainTemplateCount = $param["DomainTemplateCount"];
        }

        if (array_key_exists("PortTemplateCount",$param) and $param["PortTemplateCount"] !== null) {
            $this->PortTemplateCount = $param["PortTemplateCount"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
