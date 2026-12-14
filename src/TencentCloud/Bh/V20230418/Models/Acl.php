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
namespace TencentCloud\Bh\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 访问权限
 *
 * @method integer getId() 获取<p>访问权限ID</p>
 * @method void setId(integer $Id) 设置<p>访问权限ID</p>
 * @method string getName() 获取<p>访问权限名称</p>
 * @method void setName(string $Name) 设置<p>访问权限名称</p>
 * @method boolean getAllowDiskRedirect() 获取<p>是否开启磁盘映射</p>
 * @method void setAllowDiskRedirect(boolean $AllowDiskRedirect) 设置<p>是否开启磁盘映射</p>
 * @method boolean getAllowClipFileUp() 获取<p>是否开启剪贴板文件上行</p>
 * @method void setAllowClipFileUp(boolean $AllowClipFileUp) 设置<p>是否开启剪贴板文件上行</p>
 * @method boolean getAllowClipFileDown() 获取<p>是否开启剪贴板文件下行</p>
 * @method void setAllowClipFileDown(boolean $AllowClipFileDown) 设置<p>是否开启剪贴板文件下行</p>
 * @method boolean getAllowClipTextUp() 获取<p>是否开启剪贴板文本（目前含图片）上行</p>
 * @method void setAllowClipTextUp(boolean $AllowClipTextUp) 设置<p>是否开启剪贴板文本（目前含图片）上行</p>
 * @method boolean getAllowClipTextDown() 获取<p>是否开启剪贴板文本（目前含图片）下行</p>
 * @method void setAllowClipTextDown(boolean $AllowClipTextDown) 设置<p>是否开启剪贴板文本（目前含图片）下行</p>
 * @method boolean getAllowFileUp() 获取<p>是否开启文件传输上传</p>
 * @method void setAllowFileUp(boolean $AllowFileUp) 设置<p>是否开启文件传输上传</p>
 * @method integer getMaxFileUpSize() 获取<p>文件传输上传大小限制（预留参数，暂未启用）</p><p>单位：Byte</p>
 * @method void setMaxFileUpSize(integer $MaxFileUpSize) 设置<p>文件传输上传大小限制（预留参数，暂未启用）</p><p>单位：Byte</p>
 * @method boolean getAllowFileDown() 获取<p>是否开启文件传输下载</p>
 * @method void setAllowFileDown(boolean $AllowFileDown) 设置<p>是否开启文件传输下载</p>
 * @method integer getMaxFileDownSize() 获取<p>文件传输下载大小限制（预留参数，暂未启用）</p><p>单位：Byte</p>
 * @method void setMaxFileDownSize(integer $MaxFileDownSize) 设置<p>文件传输下载大小限制（预留参数，暂未启用）</p><p>单位：Byte</p>
 * @method boolean getAllowAnyAccount() 获取<p>是否允许任意账号登录</p>
 * @method void setAllowAnyAccount(boolean $AllowAnyAccount) 设置<p>是否允许任意账号登录</p>
 * @method array getUserSet() 获取<p>关联的用户列表</p>
 * @method void setUserSet(array $UserSet) 设置<p>关联的用户列表</p>
 * @method array getUserGroupSet() 获取<p>关联的用户组列表</p>
 * @method void setUserGroupSet(array $UserGroupSet) 设置<p>关联的用户组列表</p>
 * @method array getDeviceSet() 获取<p>关联的资产列表</p>
 * @method void setDeviceSet(array $DeviceSet) 设置<p>关联的资产列表</p>
 * @method array getDeviceGroupSet() 获取<p>关联的资产组列表</p>
 * @method void setDeviceGroupSet(array $DeviceGroupSet) 设置<p>关联的资产组列表</p>
 * @method array getAccountSet() 获取<p>关联的账号列表</p>
 * @method void setAccountSet(array $AccountSet) 设置<p>关联的账号列表</p>
 * @method array getCmdTemplateSet() 获取<p>关联的高危命令模板列表</p>
 * @method void setCmdTemplateSet(array $CmdTemplateSet) 设置<p>关联的高危命令模板列表</p>
 * @method boolean getAllowDiskFileUp() 获取<p>是否开启 RDP 磁盘映射文件上传</p>
 * @method void setAllowDiskFileUp(boolean $AllowDiskFileUp) 设置<p>是否开启 RDP 磁盘映射文件上传</p>
 * @method boolean getAllowDiskFileDown() 获取<p>是否开启 RDP 磁盘映射文件下载</p>
 * @method void setAllowDiskFileDown(boolean $AllowDiskFileDown) 设置<p>是否开启 RDP 磁盘映射文件下载</p>
 * @method boolean getAllowShellFileUp() 获取<p>是否开启 rz sz 文件上传</p>
 * @method void setAllowShellFileUp(boolean $AllowShellFileUp) 设置<p>是否开启 rz sz 文件上传</p>
 * @method boolean getAllowShellFileDown() 获取<p>是否开启 rz sz 文件下载</p>
 * @method void setAllowShellFileDown(boolean $AllowShellFileDown) 设置<p>是否开启 rz sz 文件下载</p>
 * @method boolean getAllowFileDel() 获取<p>是否开启 SFTP 文件删除</p>
 * @method void setAllowFileDel(boolean $AllowFileDel) 设置<p>是否开启 SFTP 文件删除</p>
 * @method string getValidateFrom() 获取<p>访问权限生效时间，如:&quot;2021-09-22T00:00:00+00:00&quot;<br>生效、失效时间不填则访问权限长期有效</p>
 * @method void setValidateFrom(string $ValidateFrom) 设置<p>访问权限生效时间，如:&quot;2021-09-22T00:00:00+00:00&quot;<br>生效、失效时间不填则访问权限长期有效</p>
 * @method string getValidateTo() 获取<p>访问权限失效时间，如:&quot;2021-09-23T00:00:00+00:00&quot;<br>生效、失效时间不填则访问权限长期有效</p>
 * @method void setValidateTo(string $ValidateTo) 设置<p>访问权限失效时间，如:&quot;2021-09-23T00:00:00+00:00&quot;<br>生效、失效时间不填则访问权限长期有效</p>
 * @method integer getStatus() 获取<p>访问权限状态，1 - 已生效，2 - 未生效，3 - 已过期</p>
 * @method void setStatus(integer $Status) 设置<p>访问权限状态，1 - 已生效，2 - 未生效，3 - 已过期</p>
 * @method Department getDepartment() 获取<p>所属部门的信息</p>
 * @method void setDepartment(Department $Department) 设置<p>所属部门的信息</p>
 * @method boolean getAllowAccessCredential() 获取<p>是否允许使用访问串，默认允许</p>
 * @method void setAllowAccessCredential(boolean $AllowAccessCredential) 设置<p>是否允许使用访问串，默认允许</p>
 * @method array getACTemplateSet() 获取<p>关联的数据库高危命令列表</p>
 * @method void setACTemplateSet(array $ACTemplateSet) 设置<p>关联的数据库高危命令列表</p>
 * @method array getWhiteCmds() 获取<p>关联的白命令命令</p>
 * @method void setWhiteCmds(array $WhiteCmds) 设置<p>关联的白命令命令</p>
 * @method boolean getAllowKeyboardLogger() 获取<p>是否允许记录键盘</p>
 * @method void setAllowKeyboardLogger(boolean $AllowKeyboardLogger) 设置<p>是否允许记录键盘</p>
 * @method array getAppAssetSet() 获取<p>关联的应用资产列表</p>
 * @method void setAppAssetSet(array $AppAssetSet) 设置<p>关联的应用资产列表</p>
 * @method integer getAclType() 获取<p>权限类型 0-默认普通权限 1-工单权限,2-权限工单权限</p>
 * @method void setAclType(integer $AclType) 设置<p>权限类型 0-默认普通权限 1-工单权限,2-权限工单权限</p>
 * @method string getTicketId() 获取<p>权限所属工单id</p>
 * @method void setTicketId(string $TicketId) 设置<p>权限所属工单id</p>
 * @method string getTicketName() 获取<p>权限所属工单名称</p>
 * @method void setTicketName(string $TicketName) 设置<p>权限所属工单名称</p>
 * @method integer getMaxAccessCredentialDuration() 获取<p>访问串有效期最大时长，秒数，允许使用访问串时需大于0且必须为86400整数倍</p>
 * @method void setMaxAccessCredentialDuration(integer $MaxAccessCredentialDuration) 设置<p>访问串有效期最大时长，秒数，允许使用访问串时需大于0且必须为86400整数倍</p>
 */
class Acl extends AbstractModel
{
    /**
     * @var integer <p>访问权限ID</p>
     */
    public $Id;

    /**
     * @var string <p>访问权限名称</p>
     */
    public $Name;

    /**
     * @var boolean <p>是否开启磁盘映射</p>
     */
    public $AllowDiskRedirect;

    /**
     * @var boolean <p>是否开启剪贴板文件上行</p>
     */
    public $AllowClipFileUp;

    /**
     * @var boolean <p>是否开启剪贴板文件下行</p>
     */
    public $AllowClipFileDown;

    /**
     * @var boolean <p>是否开启剪贴板文本（目前含图片）上行</p>
     */
    public $AllowClipTextUp;

    /**
     * @var boolean <p>是否开启剪贴板文本（目前含图片）下行</p>
     */
    public $AllowClipTextDown;

    /**
     * @var boolean <p>是否开启文件传输上传</p>
     */
    public $AllowFileUp;

    /**
     * @var integer <p>文件传输上传大小限制（预留参数，暂未启用）</p><p>单位：Byte</p>
     */
    public $MaxFileUpSize;

    /**
     * @var boolean <p>是否开启文件传输下载</p>
     */
    public $AllowFileDown;

    /**
     * @var integer <p>文件传输下载大小限制（预留参数，暂未启用）</p><p>单位：Byte</p>
     */
    public $MaxFileDownSize;

    /**
     * @var boolean <p>是否允许任意账号登录</p>
     */
    public $AllowAnyAccount;

    /**
     * @var array <p>关联的用户列表</p>
     */
    public $UserSet;

    /**
     * @var array <p>关联的用户组列表</p>
     */
    public $UserGroupSet;

    /**
     * @var array <p>关联的资产列表</p>
     */
    public $DeviceSet;

    /**
     * @var array <p>关联的资产组列表</p>
     */
    public $DeviceGroupSet;

    /**
     * @var array <p>关联的账号列表</p>
     */
    public $AccountSet;

    /**
     * @var array <p>关联的高危命令模板列表</p>
     */
    public $CmdTemplateSet;

    /**
     * @var boolean <p>是否开启 RDP 磁盘映射文件上传</p>
     */
    public $AllowDiskFileUp;

    /**
     * @var boolean <p>是否开启 RDP 磁盘映射文件下载</p>
     */
    public $AllowDiskFileDown;

    /**
     * @var boolean <p>是否开启 rz sz 文件上传</p>
     */
    public $AllowShellFileUp;

    /**
     * @var boolean <p>是否开启 rz sz 文件下载</p>
     */
    public $AllowShellFileDown;

    /**
     * @var boolean <p>是否开启 SFTP 文件删除</p>
     */
    public $AllowFileDel;

    /**
     * @var string <p>访问权限生效时间，如:&quot;2021-09-22T00:00:00+00:00&quot;<br>生效、失效时间不填则访问权限长期有效</p>
     */
    public $ValidateFrom;

    /**
     * @var string <p>访问权限失效时间，如:&quot;2021-09-23T00:00:00+00:00&quot;<br>生效、失效时间不填则访问权限长期有效</p>
     */
    public $ValidateTo;

    /**
     * @var integer <p>访问权限状态，1 - 已生效，2 - 未生效，3 - 已过期</p>
     */
    public $Status;

    /**
     * @var Department <p>所属部门的信息</p>
     */
    public $Department;

    /**
     * @var boolean <p>是否允许使用访问串，默认允许</p>
     */
    public $AllowAccessCredential;

    /**
     * @var array <p>关联的数据库高危命令列表</p>
     */
    public $ACTemplateSet;

    /**
     * @var array <p>关联的白命令命令</p>
     */
    public $WhiteCmds;

    /**
     * @var boolean <p>是否允许记录键盘</p>
     */
    public $AllowKeyboardLogger;

    /**
     * @var array <p>关联的应用资产列表</p>
     */
    public $AppAssetSet;

    /**
     * @var integer <p>权限类型 0-默认普通权限 1-工单权限,2-权限工单权限</p>
     */
    public $AclType;

    /**
     * @var string <p>权限所属工单id</p>
     */
    public $TicketId;

    /**
     * @var string <p>权限所属工单名称</p>
     */
    public $TicketName;

    /**
     * @var integer <p>访问串有效期最大时长，秒数，允许使用访问串时需大于0且必须为86400整数倍</p>
     */
    public $MaxAccessCredentialDuration;

    /**
     * @param integer $Id <p>访问权限ID</p>
     * @param string $Name <p>访问权限名称</p>
     * @param boolean $AllowDiskRedirect <p>是否开启磁盘映射</p>
     * @param boolean $AllowClipFileUp <p>是否开启剪贴板文件上行</p>
     * @param boolean $AllowClipFileDown <p>是否开启剪贴板文件下行</p>
     * @param boolean $AllowClipTextUp <p>是否开启剪贴板文本（目前含图片）上行</p>
     * @param boolean $AllowClipTextDown <p>是否开启剪贴板文本（目前含图片）下行</p>
     * @param boolean $AllowFileUp <p>是否开启文件传输上传</p>
     * @param integer $MaxFileUpSize <p>文件传输上传大小限制（预留参数，暂未启用）</p><p>单位：Byte</p>
     * @param boolean $AllowFileDown <p>是否开启文件传输下载</p>
     * @param integer $MaxFileDownSize <p>文件传输下载大小限制（预留参数，暂未启用）</p><p>单位：Byte</p>
     * @param boolean $AllowAnyAccount <p>是否允许任意账号登录</p>
     * @param array $UserSet <p>关联的用户列表</p>
     * @param array $UserGroupSet <p>关联的用户组列表</p>
     * @param array $DeviceSet <p>关联的资产列表</p>
     * @param array $DeviceGroupSet <p>关联的资产组列表</p>
     * @param array $AccountSet <p>关联的账号列表</p>
     * @param array $CmdTemplateSet <p>关联的高危命令模板列表</p>
     * @param boolean $AllowDiskFileUp <p>是否开启 RDP 磁盘映射文件上传</p>
     * @param boolean $AllowDiskFileDown <p>是否开启 RDP 磁盘映射文件下载</p>
     * @param boolean $AllowShellFileUp <p>是否开启 rz sz 文件上传</p>
     * @param boolean $AllowShellFileDown <p>是否开启 rz sz 文件下载</p>
     * @param boolean $AllowFileDel <p>是否开启 SFTP 文件删除</p>
     * @param string $ValidateFrom <p>访问权限生效时间，如:&quot;2021-09-22T00:00:00+00:00&quot;<br>生效、失效时间不填则访问权限长期有效</p>
     * @param string $ValidateTo <p>访问权限失效时间，如:&quot;2021-09-23T00:00:00+00:00&quot;<br>生效、失效时间不填则访问权限长期有效</p>
     * @param integer $Status <p>访问权限状态，1 - 已生效，2 - 未生效，3 - 已过期</p>
     * @param Department $Department <p>所属部门的信息</p>
     * @param boolean $AllowAccessCredential <p>是否允许使用访问串，默认允许</p>
     * @param array $ACTemplateSet <p>关联的数据库高危命令列表</p>
     * @param array $WhiteCmds <p>关联的白命令命令</p>
     * @param boolean $AllowKeyboardLogger <p>是否允许记录键盘</p>
     * @param array $AppAssetSet <p>关联的应用资产列表</p>
     * @param integer $AclType <p>权限类型 0-默认普通权限 1-工单权限,2-权限工单权限</p>
     * @param string $TicketId <p>权限所属工单id</p>
     * @param string $TicketName <p>权限所属工单名称</p>
     * @param integer $MaxAccessCredentialDuration <p>访问串有效期最大时长，秒数，允许使用访问串时需大于0且必须为86400整数倍</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("AllowDiskRedirect",$param) and $param["AllowDiskRedirect"] !== null) {
            $this->AllowDiskRedirect = $param["AllowDiskRedirect"];
        }

        if (array_key_exists("AllowClipFileUp",$param) and $param["AllowClipFileUp"] !== null) {
            $this->AllowClipFileUp = $param["AllowClipFileUp"];
        }

        if (array_key_exists("AllowClipFileDown",$param) and $param["AllowClipFileDown"] !== null) {
            $this->AllowClipFileDown = $param["AllowClipFileDown"];
        }

        if (array_key_exists("AllowClipTextUp",$param) and $param["AllowClipTextUp"] !== null) {
            $this->AllowClipTextUp = $param["AllowClipTextUp"];
        }

        if (array_key_exists("AllowClipTextDown",$param) and $param["AllowClipTextDown"] !== null) {
            $this->AllowClipTextDown = $param["AllowClipTextDown"];
        }

        if (array_key_exists("AllowFileUp",$param) and $param["AllowFileUp"] !== null) {
            $this->AllowFileUp = $param["AllowFileUp"];
        }

        if (array_key_exists("MaxFileUpSize",$param) and $param["MaxFileUpSize"] !== null) {
            $this->MaxFileUpSize = $param["MaxFileUpSize"];
        }

        if (array_key_exists("AllowFileDown",$param) and $param["AllowFileDown"] !== null) {
            $this->AllowFileDown = $param["AllowFileDown"];
        }

        if (array_key_exists("MaxFileDownSize",$param) and $param["MaxFileDownSize"] !== null) {
            $this->MaxFileDownSize = $param["MaxFileDownSize"];
        }

        if (array_key_exists("AllowAnyAccount",$param) and $param["AllowAnyAccount"] !== null) {
            $this->AllowAnyAccount = $param["AllowAnyAccount"];
        }

        if (array_key_exists("UserSet",$param) and $param["UserSet"] !== null) {
            $this->UserSet = [];
            foreach ($param["UserSet"] as $key => $value){
                $obj = new User();
                $obj->deserialize($value);
                array_push($this->UserSet, $obj);
            }
        }

        if (array_key_exists("UserGroupSet",$param) and $param["UserGroupSet"] !== null) {
            $this->UserGroupSet = [];
            foreach ($param["UserGroupSet"] as $key => $value){
                $obj = new Group();
                $obj->deserialize($value);
                array_push($this->UserGroupSet, $obj);
            }
        }

        if (array_key_exists("DeviceSet",$param) and $param["DeviceSet"] !== null) {
            $this->DeviceSet = [];
            foreach ($param["DeviceSet"] as $key => $value){
                $obj = new Device();
                $obj->deserialize($value);
                array_push($this->DeviceSet, $obj);
            }
        }

        if (array_key_exists("DeviceGroupSet",$param) and $param["DeviceGroupSet"] !== null) {
            $this->DeviceGroupSet = [];
            foreach ($param["DeviceGroupSet"] as $key => $value){
                $obj = new Group();
                $obj->deserialize($value);
                array_push($this->DeviceGroupSet, $obj);
            }
        }

        if (array_key_exists("AccountSet",$param) and $param["AccountSet"] !== null) {
            $this->AccountSet = $param["AccountSet"];
        }

        if (array_key_exists("CmdTemplateSet",$param) and $param["CmdTemplateSet"] !== null) {
            $this->CmdTemplateSet = [];
            foreach ($param["CmdTemplateSet"] as $key => $value){
                $obj = new CmdTemplate();
                $obj->deserialize($value);
                array_push($this->CmdTemplateSet, $obj);
            }
        }

        if (array_key_exists("AllowDiskFileUp",$param) and $param["AllowDiskFileUp"] !== null) {
            $this->AllowDiskFileUp = $param["AllowDiskFileUp"];
        }

        if (array_key_exists("AllowDiskFileDown",$param) and $param["AllowDiskFileDown"] !== null) {
            $this->AllowDiskFileDown = $param["AllowDiskFileDown"];
        }

        if (array_key_exists("AllowShellFileUp",$param) and $param["AllowShellFileUp"] !== null) {
            $this->AllowShellFileUp = $param["AllowShellFileUp"];
        }

        if (array_key_exists("AllowShellFileDown",$param) and $param["AllowShellFileDown"] !== null) {
            $this->AllowShellFileDown = $param["AllowShellFileDown"];
        }

        if (array_key_exists("AllowFileDel",$param) and $param["AllowFileDel"] !== null) {
            $this->AllowFileDel = $param["AllowFileDel"];
        }

        if (array_key_exists("ValidateFrom",$param) and $param["ValidateFrom"] !== null) {
            $this->ValidateFrom = $param["ValidateFrom"];
        }

        if (array_key_exists("ValidateTo",$param) and $param["ValidateTo"] !== null) {
            $this->ValidateTo = $param["ValidateTo"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Department",$param) and $param["Department"] !== null) {
            $this->Department = new Department();
            $this->Department->deserialize($param["Department"]);
        }

        if (array_key_exists("AllowAccessCredential",$param) and $param["AllowAccessCredential"] !== null) {
            $this->AllowAccessCredential = $param["AllowAccessCredential"];
        }

        if (array_key_exists("ACTemplateSet",$param) and $param["ACTemplateSet"] !== null) {
            $this->ACTemplateSet = [];
            foreach ($param["ACTemplateSet"] as $key => $value){
                $obj = new ACTemplate();
                $obj->deserialize($value);
                array_push($this->ACTemplateSet, $obj);
            }
        }

        if (array_key_exists("WhiteCmds",$param) and $param["WhiteCmds"] !== null) {
            $this->WhiteCmds = $param["WhiteCmds"];
        }

        if (array_key_exists("AllowKeyboardLogger",$param) and $param["AllowKeyboardLogger"] !== null) {
            $this->AllowKeyboardLogger = $param["AllowKeyboardLogger"];
        }

        if (array_key_exists("AppAssetSet",$param) and $param["AppAssetSet"] !== null) {
            $this->AppAssetSet = [];
            foreach ($param["AppAssetSet"] as $key => $value){
                $obj = new AppAsset();
                $obj->deserialize($value);
                array_push($this->AppAssetSet, $obj);
            }
        }

        if (array_key_exists("AclType",$param) and $param["AclType"] !== null) {
            $this->AclType = $param["AclType"];
        }

        if (array_key_exists("TicketId",$param) and $param["TicketId"] !== null) {
            $this->TicketId = $param["TicketId"];
        }

        if (array_key_exists("TicketName",$param) and $param["TicketName"] !== null) {
            $this->TicketName = $param["TicketName"];
        }

        if (array_key_exists("MaxAccessCredentialDuration",$param) and $param["MaxAccessCredentialDuration"] !== null) {
            $this->MaxAccessCredentialDuration = $param["MaxAccessCredentialDuration"];
        }
    }
}
