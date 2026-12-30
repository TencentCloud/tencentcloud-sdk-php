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
namespace TencentCloud\Clb\V20180317\Models;
use TencentCloud\Common\AbstractModel;

/**
 * SetCustomizedConfigForLoadBalancer请求参数结构体
 *
 * @method string getOperationType() 获取<p>操作类型</p><p>枚举值：</p><ul><li>ADD： 创建</li><li>DELETE： 删除</li><li>UPDATE： 修改</li><li>BIND： 绑定</li><li>UNBIND： 解绑</li><li>REPLACE： 替换</li></ul>
 * @method void setOperationType(string $OperationType) 设置<p>操作类型</p><p>枚举值：</p><ul><li>ADD： 创建</li><li>DELETE： 删除</li><li>UPDATE： 修改</li><li>BIND： 绑定</li><li>UNBIND： 解绑</li><li>REPLACE： 替换</li></ul>
 * @method string getUconfigId() 获取<p>个性化配置ID。除了创建个性化配置外，必传此字段，如：pz-1234abcd</p>
 * @method void setUconfigId(string $UconfigId) 设置<p>个性化配置ID。除了创建个性化配置外，必传此字段，如：pz-1234abcd</p>
 * @method string getConfigContent() 获取<p>个性化配置内容。创建个性化配置或修改个性化配置的内容时，必传此字段。<br>具体限制查看 <a href="https://cloud.tencent.com/document/product/214/15171">七层个性化配置</a></p>
 * @method void setConfigContent(string $ConfigContent) 设置<p>个性化配置内容。创建个性化配置或修改个性化配置的内容时，必传此字段。<br>具体限制查看 <a href="https://cloud.tencent.com/document/product/214/15171">七层个性化配置</a></p>
 * @method string getConfigName() 获取<p>个性化配置名称。创建个性化配置或修改个性化配置的名字时，必传此字段。</p>
 * @method void setConfigName(string $ConfigName) 设置<p>个性化配置名称。创建个性化配置或修改个性化配置的名字时，必传此字段。</p>
 * @method array getLoadBalancerIds() 获取<p>负载均衡实例ID。绑定解绑时，必传此字段。<br>可以通过 <a href="https://cloud.tencent.com/document/product/1108/48459">DescribeLoadBalancers</a> 接口查询。</p>
 * @method void setLoadBalancerIds(array $LoadBalancerIds) 设置<p>负载均衡实例ID。绑定解绑时，必传此字段。<br>可以通过 <a href="https://cloud.tencent.com/document/product/1108/48459">DescribeLoadBalancers</a> 接口查询。</p>
 * @method array getTags() 获取<p>标签</p>
 * @method void setTags(array $Tags) 设置<p>标签</p>
 */
class SetCustomizedConfigForLoadBalancerRequest extends AbstractModel
{
    /**
     * @var string <p>操作类型</p><p>枚举值：</p><ul><li>ADD： 创建</li><li>DELETE： 删除</li><li>UPDATE： 修改</li><li>BIND： 绑定</li><li>UNBIND： 解绑</li><li>REPLACE： 替换</li></ul>
     */
    public $OperationType;

    /**
     * @var string <p>个性化配置ID。除了创建个性化配置外，必传此字段，如：pz-1234abcd</p>
     */
    public $UconfigId;

    /**
     * @var string <p>个性化配置内容。创建个性化配置或修改个性化配置的内容时，必传此字段。<br>具体限制查看 <a href="https://cloud.tencent.com/document/product/214/15171">七层个性化配置</a></p>
     */
    public $ConfigContent;

    /**
     * @var string <p>个性化配置名称。创建个性化配置或修改个性化配置的名字时，必传此字段。</p>
     */
    public $ConfigName;

    /**
     * @var array <p>负载均衡实例ID。绑定解绑时，必传此字段。<br>可以通过 <a href="https://cloud.tencent.com/document/product/1108/48459">DescribeLoadBalancers</a> 接口查询。</p>
     */
    public $LoadBalancerIds;

    /**
     * @var array <p>标签</p>
     */
    public $Tags;

    /**
     * @param string $OperationType <p>操作类型</p><p>枚举值：</p><ul><li>ADD： 创建</li><li>DELETE： 删除</li><li>UPDATE： 修改</li><li>BIND： 绑定</li><li>UNBIND： 解绑</li><li>REPLACE： 替换</li></ul>
     * @param string $UconfigId <p>个性化配置ID。除了创建个性化配置外，必传此字段，如：pz-1234abcd</p>
     * @param string $ConfigContent <p>个性化配置内容。创建个性化配置或修改个性化配置的内容时，必传此字段。<br>具体限制查看 <a href="https://cloud.tencent.com/document/product/214/15171">七层个性化配置</a></p>
     * @param string $ConfigName <p>个性化配置名称。创建个性化配置或修改个性化配置的名字时，必传此字段。</p>
     * @param array $LoadBalancerIds <p>负载均衡实例ID。绑定解绑时，必传此字段。<br>可以通过 <a href="https://cloud.tencent.com/document/product/1108/48459">DescribeLoadBalancers</a> 接口查询。</p>
     * @param array $Tags <p>标签</p>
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
        if (array_key_exists("OperationType",$param) and $param["OperationType"] !== null) {
            $this->OperationType = $param["OperationType"];
        }

        if (array_key_exists("UconfigId",$param) and $param["UconfigId"] !== null) {
            $this->UconfigId = $param["UconfigId"];
        }

        if (array_key_exists("ConfigContent",$param) and $param["ConfigContent"] !== null) {
            $this->ConfigContent = $param["ConfigContent"];
        }

        if (array_key_exists("ConfigName",$param) and $param["ConfigName"] !== null) {
            $this->ConfigName = $param["ConfigName"];
        }

        if (array_key_exists("LoadBalancerIds",$param) and $param["LoadBalancerIds"] !== null) {
            $this->LoadBalancerIds = $param["LoadBalancerIds"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new TagInfo();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }
    }
}
