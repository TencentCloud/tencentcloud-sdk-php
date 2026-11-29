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
namespace TencentCloud\Emr\V20190103\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 计算资源高级设置
 *
 * @method array getLabels() 获取<p>节点Label数组</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLabels(array $Labels) 设置<p>节点Label数组</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getTaints() 获取<p>节点污点</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTaints(array $Taints) 设置<p>节点污点</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getPreStartUserScript() 获取<p>base64 编码的用户脚本，在初始化节点之前执行</p>
 * @method void setPreStartUserScript(string $PreStartUserScript) 设置<p>base64 编码的用户脚本，在初始化节点之前执行</p>
 * @method string getUserScript() 获取<p>base64 编码的用户脚本, 此脚本会在 k8s 组件运行后执行, 需要用户保证脚本的可重入及重试逻辑, 脚本及其生成的日志文件可在节点的 /data/ccs_userscript/ 路径查看</p>
 * @method void setUserScript(string $UserScript) 设置<p>base64 编码的用户脚本, 此脚本会在 k8s 组件运行后执行, 需要用户保证脚本的可重入及重试逻辑, 脚本及其生成的日志文件可在节点的 /data/ccs_userscript/ 路径查看</p>
 * @method string getTkeClusterNodePool() 获取<p>节点组Id</p>
 * @method void setTkeClusterNodePool(string $TkeClusterNodePool) 设置<p>节点组Id</p>
 * @method string getNodePoolJoinMode() 获取<p>加入节点池的模式</p><p>枚举值：</p><ul><li>Inherit： 从节点池继承配置</li><li>OnlyJoin： 仅加入节点池，不继承配置</li></ul><p>默认值：Inherit</p>
 * @method void setNodePoolJoinMode(string $NodePoolJoinMode) 设置<p>加入节点池的模式</p><p>枚举值：</p><ul><li>Inherit： 从节点池继承配置</li><li>OnlyJoin： 仅加入节点池，不继承配置</li></ul><p>默认值：Inherit</p>
 * @method string getPublicKeyId() 获取<p>SSH密钥ID</p>
 * @method void setPublicKeyId(string $PublicKeyId) 设置<p>SSH密钥ID</p>
 */
class ComputeResourceAdvanceParams extends AbstractModel
{
    /**
     * @var array <p>节点Label数组</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Labels;

    /**
     * @var array <p>节点污点</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Taints;

    /**
     * @var string <p>base64 编码的用户脚本，在初始化节点之前执行</p>
     */
    public $PreStartUserScript;

    /**
     * @var string <p>base64 编码的用户脚本, 此脚本会在 k8s 组件运行后执行, 需要用户保证脚本的可重入及重试逻辑, 脚本及其生成的日志文件可在节点的 /data/ccs_userscript/ 路径查看</p>
     */
    public $UserScript;

    /**
     * @var string <p>节点组Id</p>
     */
    public $TkeClusterNodePool;

    /**
     * @var string <p>加入节点池的模式</p><p>枚举值：</p><ul><li>Inherit： 从节点池继承配置</li><li>OnlyJoin： 仅加入节点池，不继承配置</li></ul><p>默认值：Inherit</p>
     */
    public $NodePoolJoinMode;

    /**
     * @var string <p>SSH密钥ID</p>
     */
    public $PublicKeyId;

    /**
     * @param array $Labels <p>节点Label数组</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Taints <p>节点污点</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $PreStartUserScript <p>base64 编码的用户脚本，在初始化节点之前执行</p>
     * @param string $UserScript <p>base64 编码的用户脚本, 此脚本会在 k8s 组件运行后执行, 需要用户保证脚本的可重入及重试逻辑, 脚本及其生成的日志文件可在节点的 /data/ccs_userscript/ 路径查看</p>
     * @param string $TkeClusterNodePool <p>节点组Id</p>
     * @param string $NodePoolJoinMode <p>加入节点池的模式</p><p>枚举值：</p><ul><li>Inherit： 从节点池继承配置</li><li>OnlyJoin： 仅加入节点池，不继承配置</li></ul><p>默认值：Inherit</p>
     * @param string $PublicKeyId <p>SSH密钥ID</p>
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
        if (array_key_exists("Labels",$param) and $param["Labels"] !== null) {
            $this->Labels = [];
            foreach ($param["Labels"] as $key => $value){
                $obj = new TkeLabel();
                $obj->deserialize($value);
                array_push($this->Labels, $obj);
            }
        }

        if (array_key_exists("Taints",$param) and $param["Taints"] !== null) {
            $this->Taints = [];
            foreach ($param["Taints"] as $key => $value){
                $obj = new Taint();
                $obj->deserialize($value);
                array_push($this->Taints, $obj);
            }
        }

        if (array_key_exists("PreStartUserScript",$param) and $param["PreStartUserScript"] !== null) {
            $this->PreStartUserScript = $param["PreStartUserScript"];
        }

        if (array_key_exists("UserScript",$param) and $param["UserScript"] !== null) {
            $this->UserScript = $param["UserScript"];
        }

        if (array_key_exists("TkeClusterNodePool",$param) and $param["TkeClusterNodePool"] !== null) {
            $this->TkeClusterNodePool = $param["TkeClusterNodePool"];
        }

        if (array_key_exists("NodePoolJoinMode",$param) and $param["NodePoolJoinMode"] !== null) {
            $this->NodePoolJoinMode = $param["NodePoolJoinMode"];
        }

        if (array_key_exists("PublicKeyId",$param) and $param["PublicKeyId"] !== null) {
            $this->PublicKeyId = $param["PublicKeyId"];
        }
    }
}
