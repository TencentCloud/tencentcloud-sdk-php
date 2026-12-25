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
 * CreateBillingPostpaidSWInstances请求参数结构体
 *
 * @method string getResourceGroupId() 获取资源组ID
 * @method void setResourceGroupId(string $ResourceGroupId) 设置资源组ID
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method array getCVMInstanceIds() 获取纳管的CVM节点列表
 * @method void setCVMInstanceIds(array $CVMInstanceIds) 设置纳管的CVM节点列表
 * @method array getExternalNodes() 获取第三方节点
 * @method void setExternalNodes(array $ExternalNodes) 设置第三方节点
 * @method array getSpotPaidNodes() 获取竞价资源购买节点
 * @method void setSpotPaidNodes(array $SpotPaidNodes) 设置竞价资源购买节点
 */
class CreateBillingPostpaidSWInstancesRequest extends AbstractModel
{
    /**
     * @var string 资源组ID
     */
    public $ResourceGroupId;

    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var array 纳管的CVM节点列表
     */
    public $CVMInstanceIds;

    /**
     * @var array 第三方节点
     */
    public $ExternalNodes;

    /**
     * @var array 竞价资源购买节点
     */
    public $SpotPaidNodes;

    /**
     * @param string $ResourceGroupId 资源组ID
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param array $CVMInstanceIds 纳管的CVM节点列表
     * @param array $ExternalNodes 第三方节点
     * @param array $SpotPaidNodes 竞价资源购买节点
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
        if (array_key_exists("ResourceGroupId",$param) and $param["ResourceGroupId"] !== null) {
            $this->ResourceGroupId = $param["ResourceGroupId"];
        }

        if (array_key_exists("TiProjectId",$param) and $param["TiProjectId"] !== null) {
            $this->TiProjectId = $param["TiProjectId"];
        }

        if (array_key_exists("CVMInstanceIds",$param) and $param["CVMInstanceIds"] !== null) {
            $this->CVMInstanceIds = $param["CVMInstanceIds"];
        }

        if (array_key_exists("ExternalNodes",$param) and $param["ExternalNodes"] !== null) {
            $this->ExternalNodes = [];
            foreach ($param["ExternalNodes"] as $key => $value){
                $obj = new ExternalNode();
                $obj->deserialize($value);
                array_push($this->ExternalNodes, $obj);
            }
        }

        if (array_key_exists("SpotPaidNodes",$param) and $param["SpotPaidNodes"] !== null) {
            $this->SpotPaidNodes = [];
            foreach ($param["SpotPaidNodes"] as $key => $value){
                $obj = new SpotPaidNode();
                $obj->deserialize($value);
                array_push($this->SpotPaidNodes, $obj);
            }
        }
    }
}
