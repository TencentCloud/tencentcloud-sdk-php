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
namespace TencentCloud\Tdmq\V20200217\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateRocketMQGroupV2请求参数结构体
 *
 * @method string getGroupId() 获取<p>消费组名称</p>
 * @method void setGroupId(string $GroupId) 设置<p>消费组名称</p>
 * @method string getNamespace() 获取<p>消费组所在的命名空间，4.x 通用集群命名空间固定为: tdmq_default</p>
 * @method void setNamespace(string $Namespace) 设置<p>消费组所在的命名空间，4.x 通用集群命名空间固定为: tdmq_default</p>
 * @method boolean getReadEnable() 获取<p>是否开启消费</p>
 * @method void setReadEnable(boolean $ReadEnable) 设置<p>是否开启消费</p>
 * @method boolean getBroadcastEnable() 获取<p>是否开启广播消费</p>
 * @method void setBroadcastEnable(boolean $BroadcastEnable) 设置<p>是否开启广播消费</p>
 * @method string getClusterId() 获取<p>集群ID</p>
 * @method void setClusterId(string $ClusterId) 设置<p>集群ID</p>
 * @method string getRemark() 获取<p>备注</p>
 * @method void setRemark(string $Remark) 设置<p>备注</p>
 * @method string getGroupType() 获取<p>Group类型（TCP/HTTP）</p>
 * @method void setGroupType(string $GroupType) 设置<p>Group类型（TCP/HTTP）</p>
 * @method integer getRetryMaxTimes() 获取<p>Group最大重试次数</p>
 * @method void setRetryMaxTimes(integer $RetryMaxTimes) 设置<p>Group最大重试次数</p>
 * @method array getTagList() 获取<p>标签列表</p>
 * @method void setTagList(array $TagList) 设置<p>标签列表</p>
 */
class CreateRocketMQGroupV2Request extends AbstractModel
{
    /**
     * @var string <p>消费组名称</p>
     */
    public $GroupId;

    /**
     * @var string <p>消费组所在的命名空间，4.x 通用集群命名空间固定为: tdmq_default</p>
     */
    public $Namespace;

    /**
     * @var boolean <p>是否开启消费</p>
     */
    public $ReadEnable;

    /**
     * @var boolean <p>是否开启广播消费</p>
     */
    public $BroadcastEnable;

    /**
     * @var string <p>集群ID</p>
     */
    public $ClusterId;

    /**
     * @var string <p>备注</p>
     */
    public $Remark;

    /**
     * @var string <p>Group类型（TCP/HTTP）</p>
     */
    public $GroupType;

    /**
     * @var integer <p>Group最大重试次数</p>
     */
    public $RetryMaxTimes;

    /**
     * @var array <p>标签列表</p>
     */
    public $TagList;

    /**
     * @param string $GroupId <p>消费组名称</p>
     * @param string $Namespace <p>消费组所在的命名空间，4.x 通用集群命名空间固定为: tdmq_default</p>
     * @param boolean $ReadEnable <p>是否开启消费</p>
     * @param boolean $BroadcastEnable <p>是否开启广播消费</p>
     * @param string $ClusterId <p>集群ID</p>
     * @param string $Remark <p>备注</p>
     * @param string $GroupType <p>Group类型（TCP/HTTP）</p>
     * @param integer $RetryMaxTimes <p>Group最大重试次数</p>
     * @param array $TagList <p>标签列表</p>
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
        if (array_key_exists("GroupId",$param) and $param["GroupId"] !== null) {
            $this->GroupId = $param["GroupId"];
        }

        if (array_key_exists("Namespace",$param) and $param["Namespace"] !== null) {
            $this->Namespace = $param["Namespace"];
        }

        if (array_key_exists("ReadEnable",$param) and $param["ReadEnable"] !== null) {
            $this->ReadEnable = $param["ReadEnable"];
        }

        if (array_key_exists("BroadcastEnable",$param) and $param["BroadcastEnable"] !== null) {
            $this->BroadcastEnable = $param["BroadcastEnable"];
        }

        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("GroupType",$param) and $param["GroupType"] !== null) {
            $this->GroupType = $param["GroupType"];
        }

        if (array_key_exists("RetryMaxTimes",$param) and $param["RetryMaxTimes"] !== null) {
            $this->RetryMaxTimes = $param["RetryMaxTimes"];
        }

        if (array_key_exists("TagList",$param) and $param["TagList"] !== null) {
            $this->TagList = [];
            foreach ($param["TagList"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->TagList, $obj);
            }
        }
    }
}
